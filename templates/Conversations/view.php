<h2>Messages</h2>

<?php if (!empty($conversation->messages)): ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Expéditeur</th>
                <th>Message</th>
                <th>Date</th>
                <th>Lu par</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($conversation->messages as $message): ?>
                <tr>
                    <td>
                        <?= h($message->sender->username) ?>
                    </td>

                    <td>
                        <?= h($message->content) ?>
                    </td>

                    <td>
                        <?= h($message->created) ?>
                    </td>

                    <td>
                        <?php if (!empty($message->message_reads)): ?>

                            <?php foreach ($message->message_reads as $messageRead): ?>
                                <div>
                                    <?= h($messageRead->user->username) ?>

                                    — <?= h($messageRead->read_at) ?>
                                </div>
                            <?php endforeach; ?>

                        <?php else: ?>

                            Non lu

                        <?php endif; ?>
                    </td>

                    <td>
                        <?= $this->Html->link(
                            'Marquer comme lu',
                            [
                                'controller' => 'MessageReads',
                                'action' => 'add',
                                $message->id,
                            ]
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php else: ?>

    <p>Aucun message dans cette conversation.</p>

<?php endif; ?>

<p>
    <?= $this->Html->link(
        'Envoyer un message',
        [
            'controller' => 'Messages',
            'action' => 'add',
            $conversation->id,
        ]
    ) ?>
</p>