<?php

use app\models\FakturPenjualan;

/* @var $model FakturPenjualan */
?>


<div style="font-size: 12px;">
    <b>Remarks</b><br/>
    <div><?= !$model->note ? '-' : $model->note ?></div>
</div>
<br/>
<br/>
<table style="width: 100%; font-size: 12px;" cellpadding="0" cellspacing="0">
    <tr>
        <td valign="top" align="center" width="50%">

            Penerima
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _____________________________<br/>

        </td>
        <td valign="top" align="center">

            Hormat Kami
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            <br/>
            _____________________________<br/>

            <?php if ($model->isBerpajak()) { ?>
                <?= Yii::$app->params['company_name'] ?>
            <?php } ?>
        </td>
    </tr>
</table>
<hr/>
<div style="width: 100%; font-size: 12px; text-align: center;">
    Halaman {PAGENO}/{nbpg}
</div>