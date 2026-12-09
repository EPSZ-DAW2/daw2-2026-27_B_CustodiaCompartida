<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<title><?= Html::encode($this->title) ?> Custodia Compartida</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php $this->head() ?>
<style>
    body { background-color: #f4f7f6; }
    .card-soft { border: 1px solid #dee2e6; border-radius: 0; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
</style>