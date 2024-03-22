<?php
return [
    'STATUS' => [
        "PENDING" => 'PENDENTE',
        "ACTIVE" => 'ATIVO',
        "BLOCK" => 'BLOQUEAR',
        "REJECT" => 'REJEITAR',
        "APPROVED" => 'APROVADO',
    ],
    'GLOBAL_PERMISSIONS' => [ //permission is = permission=>label of permission
        'USERS' => [
            'create users' => 'criar',
            'read users' => 'ler',
            'update users' => 'atualizar',
            'delete users' => 'deletar',
            'user manage permission' => 'gerenciar permissões',
        ],
        'TAGS' => [
            'create tags' => 'criar',
            'read tags' => 'ler',
            'update tags' => 'atualizar',
            'delete tags' => 'deletar',
        ],
        'DOCUMENTS' => [
            'create documents' => 'criar',
            'read documents' => 'ler',
            'update documents' => 'atualizar',
            'delete documents' => 'deletar',
            'verify documents' => 'verificar',
        ]
    ],
    'TAG_LEVEL_PERMISSIONS' => [
        'read documents in tag ' => 'ler',
        'create documents in tag ' => 'criar',
        'update documents in tag ' => 'atualizar',
        'delete documents in tag ' => 'deletar',
        'verify documents in tag ' => 'verificar',
    ],
    'DOCUMENT_LEVEL_PERMISSIONS' => [
        'read document ' => 'ler',
        'update document ' => 'atualizar',
        'delete document ' => 'deletar',
        'verify document ' => 'verificar',
    ]
];
