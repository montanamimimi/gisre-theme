<?php
/*
Template Name: Таблица данных
*/

get_header();

$source = get_field('data_source');
$data = get_table_data($source);

?>

<section class="single-banner">
  <div class="container">
    <div class="single-banner__content">
     <h1><?php the_title(); ?></h1>
    </div>
  </div>
</section>

<section class="single-text">
  <div class="container">        
        <div class="single-text__content">
          <?php the_content();  ?> 
        </div>
  </div>
</section>

<section class="gistables">

    <div class="container">

        <?php if ($data): ?>

                <?php foreach ($data as $row): ?>
                    <div class="gistables__tab">
                        <input class="gistables__input" type="checkbox" id="chck<?php echo $row['id']; ?>">
                        <label class="gistables__label" for="chck<?php echo $row['id']; ?>"><?php echo $row['name']; ?></label>
                        <div class="gistables__content">
                            <?php foreach ($row['items'] as $item): ?>
                                <?php echo $item['label'] ? '<b>' . $item['label'] . ': </b>': ""; ?><?php echo $item['value']; ?> <?php echo $item['units']; ?><br>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>