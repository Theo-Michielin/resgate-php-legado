<?php
function linha($rotulo, $valor, $classe = '')
{
    echo '<tr class="' . $classe . '"><th>' . $rotulo . '</th><td>' . $valor . '</td></tr>';
}
