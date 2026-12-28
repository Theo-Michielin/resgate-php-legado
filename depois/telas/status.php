<?php $etapa = Balcao\Status::from($ordem['status'])->numero(); ?>
<span class="status <?= str_replace(' ', '-', e($ordem['status'])) ?>"><span class="marcas" aria-hidden="true"><?php
for ($marca = 1; $marca <= count(Balcao\Status::cases()); $marca++) {
    echo $marca <= $etapa ? '<i class="feita"></i>' : '<i></i>';
}
?></span><?= e($ordem['status']) ?></span>
