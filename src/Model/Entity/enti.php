<?php

/**
 * gen.php
 * Génération automatique des entités et de la classe Request
 * + Détection des clés étrangères -> relations objet entre entités
 */

declare(strict_types=1);
use App\Core\Database;
// 1. Définition des dossiers
$entityDir = __DIR__;                                      // /src/Model/Entity
$srcDir    = dirname(__DIR__);                            // /src/Model
$rootDir   = dirname(__DIR__, 3);                         // Racine du projet

// 2. Recherche du fichier Database.php dans le projet
$databasePath = null;
$possiblePaths = [
    $rootDir . '/Database.php',
    $srcDir . '/Database.php',
    $rootDir . '/src/Database.php',
    $rootDir . '/src/Model/Database.php',
    $rootDir . '/src/Core/Database.php',
    $rootDir . '/config/Database.php',
];

foreach ($possiblePaths as $path) {
    if (file_exists($path)) {
        $databasePath = $path;
        break;
    }
}

if (!$databasePath) {
    die("Erreur : Impossible de trouver Database.php. Vérifiez son emplacement." . PHP_EOL);
}

require_once $databasePath;

// Dossier pour la classe Request (dans src/Http)
$httpDir = $rootDir . '/src/Http';
if (!is_dir($httpDir)) {
    mkdir($httpDir, 0777, true);
}

// ======================================================
// 1. GENERER LA CLASSE REQUEST
// ======================================================
$requestFilePath = $httpDir . '/Request.php';
file_put_contents($requestFilePath, generateRequestClass());
echo "Classe Request générée : $requestFilePath" . PHP_EOL . PHP_EOL;

// ======================================================
// 2. RECUPERER LA LISTE DES TABLES
// ======================================================
$isSqlite = false;

try {
    $sqlTables = "
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
    ";

    try {
        $tablesObj = Database::query($sqlTables, false);
        $tables = array_map(fn($t) => $t->table_name, $tablesObj);
    } catch (PDOException $e) {
        // Fallback SQLite
        $isSqlite = true;
        $sqlSqlite = "SELECT name AS table_name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'";
        $tablesObj = Database::query($sqlSqlite, false);
        $tables = array_map(fn($t) => $t->table_name, $tablesObj);
    }

} catch (Exception $e) {
    die("Erreur de connexion/récupération : " . $e->getMessage() . PHP_EOL);
}

if (empty($tables)) {
    die("Aucune table trouvée." . PHP_EOL);
}

echo "Tables trouvées : " . implode(', ', $tables) . PHP_EOL . PHP_EOL;

// Table de correspondance "nom de table" -> "nom de classe", utile pour résoudre les FK
$tableToClass = [];
foreach ($tables as $t) {
    $tableToClass[$t] = toClassName($t);
}

// ======================================================
// 3. GENERER LES CLASSES ENTITY
// ======================================================
foreach ($tables as $table) {
    $columns     = getTableColumns($table);
    $foreignKeys = getForeignKeys($table, $isSqlite);
    $className   = toClassName($table);

    $classCode = generateEntityClass($className, $table, $columns, $foreignKeys, $tableToClass);

    $filePath = $entityDir . '/' . $className . '.php';
    file_put_contents($filePath, $classCode);

    $relInfo = empty($foreignKeys) ? '' : ' (relations: ' . implode(', ', array_column($foreignKeys, 'relatedClass')) . ')';
    echo "Entité générée : $filePath$relInfo" . PHP_EOL;
}

echo PHP_EOL . "Terminé ! Classe Request + " . count($tables) . " entité(s) générée(s)." . PHP_EOL;


// ======================================================
// FONCTIONS UTILITAIRES
// ======================================================

function generateRequestClass(): string
{
    return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Http;

class Request
{
    private array $get;
    private array $post;
    private array $server;

    public function __construct(array $get = [], array $post = [], array $server = [])
    {
        $this->get = $get;
        $this->post = $post;
        $this->server = $server;
    }

    public static function createFromGlobals(): self
    {
        return new self($_GET, $_POST, $_SERVER);
    }

    public function getPost(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function hasPost(string $key): bool
    {
        return isset($this->post[$key]);
    }

    public function allPost(): array
    {
        return $this->post;
    }

    public function getQuery(string $key, mixed $default = null): mixed
    {
        return $this->get[$key] ?? $default;
    }

    public function hasQuery(string $key): bool
    {
        return isset($this->get[$key]);
    }

    public function allQuery(): array
    {
        return $this->get;
    }

    public function getServer(string $key, mixed $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    public function getMethod(): string
    {
        return strtoupper((string) $this->getServer('REQUEST_METHOD', 'GET'));
    }

    public function isPost(): bool
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->getMethod() === 'GET';
    }

    public function getUri(): string
    {
        $uri = (string) $this->getServer('REQUEST_URI', '/');
        return explode('?', $uri)[0];
    }
}
PHP;
}

function getTableColumns(string $table): array
{
    try {
        $sql = "
            SELECT column_name, data_type, is_nullable
            FROM information_schema.columns
            WHERE table_schema = 'public' AND table_name = :table
            ORDER BY ordinal_position
        ";
        $stmt = Database::prepare($sql, ['table' => $table]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $stmt = Database::prepare("PRAGMA table_info($table)", []);
        $sqliteCols = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $columns = [];
        foreach ($sqliteCols as $col) {
            $columns[] = [
                'column_name' => $col['name'],
                'data_type'   => $col['type'],
                'is_nullable' => $col['notnull'] == 0 ? 'YES' : 'NO'
            ];
        }
        return $columns;
    }
}

/**
 * Retourne les clés étrangères d'une table sous la forme :
 * [
 *   'role_id' => ['foreignTable' => 'roles', 'nullable' => false],
 *   ...
 * ]
 * Utilise les vraies contraintes FK déclarées en base (pas une simple
 * déduction sur le nom de colonne "_id") pour éviter les faux positifs.
 */
function getForeignKeys(string $table, bool $isSqlite): array
{
    $result = [];

    if ($isSqlite) {
        try {
            $stmt = Database::prepare("PRAGMA foreign_key_list($table)", []);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Il faut aussi savoir si la colonne FK accepte NULL
            $colsStmt = Database::prepare("PRAGMA table_info($table)", []);
            $cols = $colsStmt->fetchAll(PDO::FETCH_ASSOC);
            $nullableMap = [];
            foreach ($cols as $c) {
                $nullableMap[$c['name']] = $c['notnull'] == 0;
            }

            foreach ($rows as $row) {
                $column = $row['from'];
                $result[$column] = [
                    'foreignTable' => $row['table'],
                    'nullable'     => $nullableMap[$column] ?? true,
                ];
            }
        } catch (PDOException $e) {
            // Pas de FK exploitable en SQLite, on continue sans relation
        }

        return $result;
    }

    // PostgreSQL : lecture des vraies contraintes FOREIGN KEY
    try {
        $sql = "
            SELECT
                kcu.column_name,
                ccu.table_name AS foreign_table_name,
                col.is_nullable
            FROM information_schema.table_constraints AS tc
            JOIN information_schema.key_column_usage AS kcu
                ON tc.constraint_name = kcu.constraint_name
                AND tc.table_schema = kcu.table_schema
            JOIN information_schema.constraint_column_usage AS ccu
                ON ccu.constraint_name = tc.constraint_name
                AND ccu.table_schema = tc.table_schema
            JOIN information_schema.columns AS col
                ON col.table_name = tc.table_name
                AND col.column_name = kcu.column_name
                AND col.table_schema = tc.table_schema
            WHERE tc.constraint_type = 'FOREIGN KEY'
                AND tc.table_schema = 'public'
                AND tc.table_name = :table
        ";
        $stmt = Database::prepare($sql, ['table' => $table]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            $result[$row['column_name']] = [
                'foreignTable' => $row['foreign_table_name'],
                'nullable'     => $row['is_nullable'] === 'YES',
            ];
        }
    } catch (PDOException $e) {
        // Pas de FK exploitable, on continue sans relation
    }

    return $result;
}

function toClassName(string $table): string
{
    $singular = preg_replace('/s$/', '', $table);
    $parts = explode('_', $singular);
    $parts = array_map('ucfirst', $parts);

    return implode('', $parts);
}

function pgTypeToPhpType(string $pgType): string
{
    $type = strtolower($pgType);
    if (str_contains($type, 'int') || str_contains($type, 'serial')) {
        return 'int';
    }
    if (str_contains($type, 'float') || str_contains($type, 'double') || str_contains($type, 'numeric') || str_contains($type, 'decimal') || str_contains($type, 'real')) {
        return 'float';
    }
    if (str_contains($type, 'bool')) {
        return 'bool';
    }
    return 'string';
}

function toCamelCase(string $columnName): string
{
    $parts = explode('_', $columnName);
    $first = array_shift($parts);
    $rest = array_map('ucfirst', $parts);
    return $first . implode('', $rest);
}

/**
 * Déduit le nom de propriété "relation" à partir du nom de colonne FK.
 * Ex: 'role_id' -> 'role', 'etablissement_id' -> 'etablissement'
 */
function relationPropertyName(string $fkColumn): string
{
    $withoutId = preg_replace('/_id$/', '', $fkColumn);
    return toCamelCase($withoutId);
}

function generateEntityClass(
    string $className,
    string $table,
    array $columns,
    array $foreignKeys,
    array $tableToClass
): string {
    $properties         = '';
    $constructorParams  = [];
    $constructorBody    = '';
    $toEntityArgs       = [];
    $gettersSetters     = '';

    // Enrichit chaque FK avec le nom de classe liée (utilisé aussi pour le récap console)
    foreach ($foreignKeys as $col => &$fk) {
        $fk['relatedClass'] = $tableToClass[$fk['foreignTable']] ?? toClassName($fk['foreignTable']);
    }
    unset($fk);

    foreach ($columns as $col) {
        $columnName = $col['column_name'];

        // --- Cas 1 : colonne de clé étrangère -> propriété "relation objet" ---
        if (isset($foreignKeys[$columnName])) {
            $fk           = $foreignKeys[$columnName];
            $relatedClass = $fk['relatedClass'];
            $nullable     = $fk['nullable'];
            $propName     = relationPropertyName($columnName);
            $typeHint     = $nullable ? "?$relatedClass" : $relatedClass;

            $properties .= "    private $typeHint \$$propName;\n";

            $default = $nullable ? " = null" : "";
            $constructorParams[] = "$typeHint \$$propName$default";
            $constructorBody .= "        \$this->$propName = \$$propName;\n";

            // On délègue à l'entité liée le soin de piocher ses propres colonnes
            // dans le même $data (résultat d'une jointure SQL sur cette FK).
            if ($nullable) {
                $toEntityArgs[] = "$propName: !empty(\$data->$columnName) ? $relatedClass::toEntity(\$data) : null";
            } else {
                $toEntityArgs[] = "$propName: $relatedClass::toEntity(\$data)";
            }

            $methodSuffix = ucfirst($propName);
            $gettersSetters .= "\n    public function get$methodSuffix(): $typeHint\n    {\n        return \$this->$propName;\n    }\n";
            $gettersSetters .= "\n    public function set$methodSuffix($typeHint \$$propName): self\n    {\n        \$this->$propName = \$$propName;\n        return \$this;\n    }\n";

            continue;
        }

        // --- Cas 2 : colonne normale -> propriété scalaire, comme avant ---
        $propName   = toCamelCase($columnName);
        $phpType    = pgTypeToPhpType($col['data_type']);
        $nullable   = $col['is_nullable'] === 'YES';
        $typeHint   = $nullable ? "?$phpType" : $phpType;

        $properties .= "    private $typeHint \$$propName;\n";

        $default = $nullable ? " = null" : "";
        $constructorParams[] = "$typeHint \$$propName$default";
        $constructorBody .= "        \$this->$propName = \$$propName;\n";

        if ($nullable) {
            $toEntityArgs[] = "$propName: isset(\$data->$columnName) ? ($phpType)\$data->$columnName : null";
        } else {
            $toEntityArgs[] = "$propName: ($phpType)(\$data->$columnName ?? null)";
        }

        $methodSuffix = ucfirst($propName);
        $gettersSetters .= "\n    public function get$methodSuffix(): $typeHint\n    {\n        return \$this->$propName;\n    }\n";
        $gettersSetters .= "\n    public function set$methodSuffix($typeHint \$$propName): self\n    {\n        \$this->$propName = \$$propName;\n        return \$this;\n    }\n";
    }

    $constructorParamsStr = implode(", ", $constructorParams);
    $toEntityArgsStr      = implode(",\n            ", $toEntityArgs);

    $relationNote = '';
    if (!empty($foreignKeys)) {
        $relationNote = " * Relations : " . implode(', ', array_map(
            fn($col, $fk) => relationPropertyName($col) . " -> " . $fk['relatedClass'],
            array_keys($foreignKeys),
            $foreignKeys
        )) . "\n";
    }

    $code = "<?php\n\ndeclare(strict_types=1);\n\n";
    $code .= "namespace App\\Model\\Entity;\n\n";
    $code .= "use stdClass;\n\n";
    $code .= "/**\n * Entité générée automatiquement à partir de la table \"$table\"\n";
    $code .= $relationNote;
    $code .= " */\n";
    $code .= "class $className\n{\n";
    $code .= $properties;
    $code .= "\n    public function __construct($constructorParamsStr)\n    {\n";
    $code .= $constructorBody;
    $code .= "    }\n";

    $code .= "\n    /**\n     * Transforme l'objet stdClass (résultat d'une requête, éventuellement\n";
    $code .= "     * avec JOIN sur les tables liées) en instance $className.\n";
    $code .= "     * Les relations sont hydratées via ClasseListée::toEntity(\$data)\n";
    $code .= "     * sur ce même \$data -> la requête SQL doit donc fournir les\n";
    $code .= "     * colonnes des tables liées (JOIN), sans collision de noms de colonnes.\n";
    $code .= "     */\n";
    $code .= "    public static function toEntity(stdClass \$data): self\n    {\n";
    $code .= "        return new self(\n            $toEntityArgsStr\n        );\n    }\n";

    $code .= $gettersSetters;
    $code .= "}\n";

    return $code;
}