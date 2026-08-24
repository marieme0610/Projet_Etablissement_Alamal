



J’ai travaillé sur la mise en place de la pagination de la liste des inscriptions. Au début, je récupérais les inscriptions et j’utilisais count() pour connaître le nombre de lignes. Mais avec la pagination, je dois distinguer le nombre total d’inscriptions du nombre d’inscriptions affichées sur une page.

Pour récupérer le nombre total de lignes qui correspondent aux filtres, j’ai ajouté dans ma requête SQL COUNT(ev.id) OVER() AS totalpage. Cela me permet de connaître le nombre total de résultats même lorsque j’utilise LIMIT pour limiter les résultats affichés.

Pour récupérer ce totalpage, je récupère le premier élément du tableau avec reset(). Je n’ai pas utilisé $recup[0] parce qu’on nous avait demandé de ne pas utiliser les crochets [0] pour récupérer le premier élément d’un tableau d’objets. J’ai donc fait :

$premier = reset($recup);
$totalLigne = $premier ? $premier->totalpage : 0;

J’ai ensuite créé un DTO Pagable qui contient la page actuelle, la limite et le nombre total de lignes. J’ai ajouté une méthode getTotalPage() qui permet de calculer le nombre total de pages avec ceil(). Par exemple, si j’ai 5 lignes et que j’affiche 2 lignes par page, j’aurai 3 pages.

J’ai également compris le fonctionnement de OFFSET. Il permet à SQL de savoir combien de lignes il doit sauter avant de récupérer les résultats. Avec une limite de 2 lignes, la page 1 utilise OFFSET 0, la page 2 utilise OFFSET 2 et la page 3 utilise OFFSET 4. J’utilise donc la formule :

$offset = ($infoPage->page - 1) * $infoPage->limite;

J’ai ensuite ajouté LIMIT et OFFSET dans ma requête SQL afin de récupérer uniquement les inscriptions correspondant à la page demandée.

J’ai rencontré un problème avec l’initialisation de Pagable. J’avais mis new Pagable(0, 0, 0), mais cela posait problème pour LIMIT et OFFSET. J’ai compris qu’il fallait commencer avec une vraie page et une vraie limite, par exemple new Pagable(1, 2, 0).

J’ai aussi compris que le nombre total de lignes varie selon les filtres. Par exemple, sans filtre je peux avoir 10 inscriptions, avec une classe sélectionnée je peux en avoir 4 et avec une recherche seulement 2. C’est pour cette raison que le totalLigne doit être calculé avec les filtres actifs.

Enfin, dans la vue, j’utilise getTotalPage() pour savoir combien de boutons de pagination afficher. La boucle for parcourt le nombre total de pages et génère les liens 1, 2, 3, etc.

Au final, j’ai compris que totalLigne représente le nombre total de résultats, limite le nombre de résultats par page, page la page actuelle, totalPage le nombre de pages et offset le nombre de lignes que SQL doit ignorer avant de récupérer les résultats.