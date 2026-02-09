<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Personne $personne
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Personne'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="personne form content">
            <?= $this->Form->create($personne) ?>
            <fieldset>
                <legend><?= __('Add Personne') ?></legend>
                <?php
                    echo $this->Form->create($personne);
                    echo $this->Form->control('nom');
                    echo $this->Form->control('prenom');
                    echo $this->Form->control('biographie');
                    echo $this->Form->control('birth_date', ['type' => 'date']);
                    echo $this->Form->button(__('Sauvegarder'));
                    echo $this->Form->end();
                ?>
            </fieldset>
        </div>
    </div>
</div>
