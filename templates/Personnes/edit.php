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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $personne->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $personne->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Personnes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="personnes form content">
            <?= $this->Form->create($personne) ?>
            <fieldset>
                <legend><?= __('Edit Personne') ?></legend>
                <?php
                    echo $this->Form->control('nom');
                    echo $this->Form->control('prenom');
                    echo $this->Form->control('biographie');
                    echo $this->Form->control('date_de_naissance', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
