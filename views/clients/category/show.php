 <?php

    use App\Database\Connection;

    use App\Models\Repository\CategoryTable;

    $id = (int) $params['id'];
    $slug = $params['slug'];
    $pdo = Connection::getPDO();
    $table = new CategoryTable($pdo);

    $category = $table->findCategory($id);


    if ($category->getSlug() !== $slug) {
        $url = $router->url('post', ['slug' => $category->getSlug(), 'id' => $id]);
        http_response_code(301);
        header('Location: ' . $url);
        exit();
    }
    $title = "Category {$category->getName()}";
    //Pagination
    [$posts, $paginatedquery] = $table->findPaginatedCategory($category);
    //fin pagination
    $link = $router->url('category', ['id' => $category->getId(), 'slug' => $category->getSlug()]);

    ?>

 <h1><?= e($title) ?></h1>

 <?php require dirname(__DIR__) . '/layouts/card.php'; ?>
 <nav aria-label="Page navigation example">
     <ul class="pagination justify-content-center">
         <?= $paginatedquery->getPreviousLink($link) ?>
         <?= $paginatedquery->getNextLink($link) ?>

     </ul>
 </nav>