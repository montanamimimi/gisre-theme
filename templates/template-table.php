<?php
/*
Template Name: Таблица данных
*/

get_header();

$source = get_field('data_source');
$results = get_table_data($source);
$data = $results['data'];
$filters = $results['filters'];

$searchType = false;

if (isset($_GET['type'])) {
  $searchType = $_GET['type'];
}

?>

<?php get_template_part('template-parts/page', 'hero'); ?>

<section class="single-text">
  <div class="container">        
        <div class="single-text__content">
          <?php the_content();  ?> 
        </div>
  </div>
</section>

<?php if (count($filters) > 0): ?>
<section>
    <div class="container">
        <div class="gistables__options">

            <form class="options" method="GET">
            <div class="options__item">
                <input type="radio" name="type" value="ALL" id="ALL"
                <?php if (!$searchType || $searchType == 'ALL') {
                    echo 'checked';
                } ?>
                >
                <label for="ALL"><?php echo __('Все регионы', 'gisre-plugin') ?></label>
            </div>
            <?php                                        
                foreach ($filters as $key => $value) { 
            ?>  <div class="options__item">
                    <input 
                    type="radio" 
                    name="type" 
                    id="<?php echo $key ?>" 
                    value="<?php echo $key ?>"
                    <?php if ($searchType === $key) {
                    echo 'checked';
                    } ?>
                    >
                    <label for="<?php echo $key ?>"><?php echo $value;  ?></label>
                </div>                  

            <?php } ?>   
            <button type="submit" class="mb-2 mt-2 options__button"><?php echo __('Применить фильтр', 'gisre-plugin') ?></button>
        </form>

        </div>
    </div>
</section>
<?php endif; ?>
<section class="gistables">

    <div class="container">

        <?php if ($data): ?>

                <?php foreach ($data as $row): ?>
                    <div class="gistables__tab">
                        <input class="gistables__input" type="checkbox" id="chck<?php echo $row['id']; ?>">
                        <label class="gistables__label" for="chck<?php echo $row['id']; ?>"><?php echo $row['name']; ?></label>
                        <div class="gistables__content">
                            <?php foreach ($row['items'] as $item) {
                              if ($item['value']) {
                              echo $item['label'] ? '<b>' . $item['label'] . ': </b>': "";
                              echo $item['value']; ?> <?php echo $item['units'] . '<br>'; 
                              }

                            }  ?>
                            
                        </div>
                    </div>
                <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>