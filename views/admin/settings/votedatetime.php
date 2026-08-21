<?php

/** @var \Ilch\View $this */

$start_datetime = $this->escape($this->originalInput('start_datetime', $this->get('start_datetime')));
$end_datetime = $this->escape($this->originalInput('end_datetime', $this->get('end_datetime')));
?>
<form method="POST" action="">
    <?=$this->getTokenField() ?>
    <h1><?=$this->getTrans('start_datetime') ?></h1>
    <div class="row mb-3<?=$this->validation()->hasError('start_datetime') ? ' has-error' : '' ?>">
        <label for="start_datetime" class="col-xl-2 col-form-label">
            <?=$this->getTrans('start_datetimeText') ?>:
        </label>
        <div class="col-xl-4">
            <input type="datetime-local"
                   class="form-control"
                   id="start_datetime"
                   name="start_datetime"
                   value="<?=$start_datetime ? (new Ilch\Date($start_datetime))->format('Y-m-d\TH:i') : '' ?>" />
        </div>
    </div>

    <h1><?=$this->getTrans('end_datetime') ?></h1>
    <div class="row mb-3<?=$this->validation()->hasError('end_datetime') ? ' has-error' : '' ?>">
        <label for="end_datetime" class="col-xl-2 col-form-label">
            <?=$this->getTrans('end_datetimeText') ?>:
        </label>
        <div class="col-xl-4">
            <input type="datetime-local"
                   class="form-control"
                   id="end_datetime"
                   name="end_datetime"
                   value="<?=$end_datetime ? (new Ilch\Date($end_datetime))->format('Y-m-d\TH:i') : '' ?>" />
        </div>
    </div>

    <?=$this->getSaveBar('edit') ?>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('start_datetime');
    const endInput = document.getElementById('end_datetime');

    function syncDateLimits() {
        if (startInput.value) {
            endInput.min = startInput.value;
        } else {
            endInput.removeAttribute('min');
        }
        if (endInput.value) {
            startInput.max = endInput.value;
        } else {
            startInput.removeAttribute('max');
        }
    }

    startInput.addEventListener('change', syncDateLimits);
    endInput.addEventListener('change', syncDateLimits);
    syncDateLimits();
});
</script>
