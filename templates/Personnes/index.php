<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Personne> $personnes
 */
?>
<div class="personnes index content">
    <?= $this->Html->link(__('New Personne'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Personnes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nom') ?></th>
                    <th><?= $this->Paginator->sort('prenom') ?></th>
                    <th><?= $this->Paginator->sort('biographie') ?></th>
                    <th><?= $this->Paginator->sort('date_de_naissance') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personnes as $personne): ?>
                <tr>
                    <td><?= $this->Number->format($personne->id) ?></td>
                    <td><?= h($personne->nom) ?></td>
                    <td><?= h($personne->prenom) ?></td>
                    <td><?= h($personne->biographie) ?></td>
                    <td><?= h($personne->date_de_naissance) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $personne->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $personne->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $personne->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $personne->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>