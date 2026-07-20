<h1>Application de messagerie</h1>

<p>
    Bienvenue dans l’application de messagerie.
</p>

<hr>

<h2>Utilisateurs</h2>

<p>
    <?= $this->Html->link(
        'Voir les utilisateurs',
        [
            'controller' => 'Users',
            'action' => 'index',
        ]
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Créer un utilisateur',
        [
            'controller' => 'Users',
            'action' => 'add',
        ]
    ) ?>
</p>

<hr>

<h2>Amis</h2>

<p>
    <?= $this->Html->link(
        'Voir les demandes d’amis',
        [
            'controller' => 'Friendships',
            'action' => 'index',
        ]
    ) ?>
</p>

<hr>

<h2>Conversations</h2>

<p>
    <?= $this->Html->link(
        'Voir les conversations',
        [
            'controller' => 'Conversations',
            'action' => 'index',
        ]
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Créer une conversation',
        [
            'controller' => 'Conversations',
            'action' => 'add',
        ]
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Voir les participants',
        [
            'controller' => 'ConversationUsers',
            'action' => 'index',
        ]
    ) ?>
</p>

<hr>

<h2>Messages</h2>

<p>
    <?= $this->Html->link(
        'Voir tous les messages',
        [
            'controller' => 'Messages',
            'action' => 'index',
        ]
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Envoyer un message',
        [
            'controller' => 'Messages',
            'action' => 'add',
        ]
    ) ?>
</p>

<p>
    <?= $this->Html->link(
        'Voir les confirmations de lecture',
        [
            'controller' => 'MessageReads',
            'action' => 'index',
        ]
    ) ?>
</p>