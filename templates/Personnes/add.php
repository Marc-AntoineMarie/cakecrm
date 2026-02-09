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
            <?= $this->Html->link(__('List Personnes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="personnes form content">
            <?= $this->Form->create($personne) ?>
            <fieldset>
                <legend><?= __('Add Personne') ?></legend>
                <?php
                    echo $this->Form->create($personne);
                    echo $this->Form->control('prenom');
                    echo $this->Form->control('biographie');
                    echo $this->Form->control('date_de_naissance');
                    echo $this->Form->button(__('Sauvegarder'));
                    echo $this->Form->end();
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
