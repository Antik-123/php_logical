<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>recommended books</h1>

  <?php 
  $books = [
   [
   'name' => 'do android dream   of electric sheep',
    'author' => "philip k . dick",
    'releaseYear' => 1968,
    'purchaseUrl' => 'http://example.com'

   ],

   [
    'name' =>"project hail",
    'author' => "Andy weir",
    'releaseYear' => 1968,
    'purchaseUrl' => "http://example.com"
   ],

   [
    'name' =>"project martin",
    'author' => "Andy weir",
    'releaseYear' => 2011,
    'purchaseUrl' => "http://example.com"
   ]

  ];

  function filterByAuthor(){
    return 'gibrish';

  }
  ?>

  <ul>
    <?php foreach($books as $book) : ?>
      <?php 
        if($book['author'] == 'Andy weir'): ?>
     <li>
      <a href="<?= $book['purchaseUrl'] ?>">
        <?= $book['name']; ?>
        <?=$book['releaseYear'] ?>
      </a>
      
    </li>

    <?php endif; ?>

    <?php endforeach; ?>
  </ul>

  <p>
    <?= filterByAuthor(); ?>
  </p>
</body>
</html>