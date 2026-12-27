<?php
function linha($classe = '', $rotulo, $valor)
{
    echo '<tr class="' . $classe . '"><th>' . $rotulo . '</th><td>' . $valor . '</td></tr>';
}
