<?php
$pageTitle   = 'Animals';
$currentPage = 'animals.php';
require_once 'header.php';

$animals = [
  ['red-panda.jpg',    'Red panda',         'Forests of the Himalayas',         'A treetop explorer with a wonderfully bushy tail.'],
  ['african-lion.jpg',         'African lion',      'African grasslands',               'Meet the big cat that lives in a family pride.'],
  ['giraffe.jpg',      'Giraffe',           'African savannas',                 'Long legs, a long neck and a love of leafy snacks.'],
  ['ring-tailed-lemur.jpg',        'Ring-tailed lemur', 'Woodlands of Madagascar',          'Look out for that unmistakable striped tail.'],
  ['humboltd-penguin.jpg',      'Humboldt penguin',  'Coasts of South America',          'An expert swimmer with flippers made for diving.'],
  ['asian-elephants.jpg',     'Asian elephant',    'Forests and grasslands of Asia',   'A clever giant with an extraordinary trunk.'],
  ['meerkat.jpg',      'Meerkat',           'Southern African deserts',         'Small but watchful: the lookout of the group.'],
  ['snow-leopard.jpg', 'Snow leopard',      'Mountains of Central Asia',        'A rocky-habitat climber with a thick, spotted coat.'],
  ['greater-flamingo.jpg',     'Greater flamingo',  'Wetlands and shallow lakes',       'Pink feathers and long legs made for wading.'],
];
?>

  <main id="main-content" class="container py-5 mt-lg-4">
    <div class="page-intro">
      <h1>Meet our Animals</h1>
      <p>Discover over 250 species and explore naturalistic habitats. Here are a few of the wonderful animals you can meet.</p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      <?php foreach ($animals as [$img, $name, $habitat, $text]): ?>
        <div class="col">
          <article class="card-rza h-100">
            <div class="ratio ratio-16x9"><img src="images/<?= $img ?>" alt="<?= $name ?>" class="img-cover"></div>
            <div class="p-4">
              <h2 class="h3 mb-2"><?= htmlspecialchars($name) ?></h2>
              <p class="animal-habitat mb-2"><?= htmlspecialchars($habitat) ?></p>
              <p class="fs-5 mb-0"><?= htmlspecialchars($text) ?></p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

<?php require_once 'footer.php'; ?>
