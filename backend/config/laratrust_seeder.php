<?php

return [

    /**
     * واش الـ seeder ينشئ users ديال test لكل role؟
     * حنا غادي نخليو false حيت غادي نضيفو users يدوياً.
     */
    'create_users' => true,

    /**
     * واش يفرّغ جميع الجداول ديال laratrust قبل ما يدير seeding؟
     * كنخليوها true باش كل مرة تبدا بقاعدة بيانات نقية.
     */
    'truncate_tables' => true,

    /**
     * هنا كنحددو الـ roles والـ permissions ديالهم.
     */
  'roles_structure' => [
    'admin' => [
        'users' => 'c,r,u,d',
        'tasks' => 'c,r,u,d',
    ],
    'user' => [
        'tasks' => 'c,r,u,d',
    ],
],


    /**
     * الماب ديال الاختصارات:
     * c = create, r = read, u = update, d = delete
     */
    'permissions_map' => [
        'c' => 'create',
        'r' => 'read',
        'u' => 'update',
        'd' => 'delete',
    ],
];
