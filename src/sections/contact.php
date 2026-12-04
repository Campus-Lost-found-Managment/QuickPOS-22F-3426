<?php

// $values and $errors come from public/index.php
$fields = [
    'name' => ['label' => 'Name', 'type' => 'text', 'autocomplete' => 'name'],
    'email' => ['label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'],
    'message' => ['label' => 'Message', 'type' => 'textarea', 'autocomplete' => 'off'],
];
?>
<section class="section container contact" id="contact">
    <div>
        <h2>Ask us about QuickPOS</h2>
        <p class="contact__intro">Tell us about your shop and what you need at the counter.</p>
    </div>

    <!-- "novalidate" turns off the browser's own messages, so PHP always checks the form -->
    <form class="contact__form" method="post" action="index.php#contact" novalidate>
        <?php if ($errors !== []): ?>
            <p class="form-error" role="alert">Your message was not sent. Please correct the fields below.</p>
        <?php endif; ?>

        <?php foreach ($fields as $name => $field): ?>
            <?php
            $attributes = 'id="' . $name . '" name="' . $name . '" autocomplete="' . $field['autocomplete'] . '" required';
            if (isset($errors[$name])) {
                $attributes .= ' aria-invalid="true" aria-describedby="' . $name . '-error"';
            }
            ?>
            <div class="field">
                <label for="<?= $name ?>"><?= $field['label'] ?></label>
                <?php if ($field['type'] === 'textarea'): ?>
                    <textarea rows="5" <?= $attributes ?>><?= e($values[$name]) ?></textarea>
                <?php else: ?>
                    <input type="<?= $field['type'] ?>" value="<?= e($values[$name]) ?>" <?= $attributes ?>>
                <?php endif; ?>
                <?php if (isset($errors[$name])): ?>
                    <p class="form-error" id="<?= $name ?>-error"><?= e($errors[$name]) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <button class="button" type="submit">Send message</button>
    </form>
</section>
