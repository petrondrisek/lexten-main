<?php 
$databasesEnv = $env->getCollection("DB");

$connections = [];
$databases   = [];

foreach ($databasesEnv as $key => $db) {
    [$host, $port] = explode(':', $db['HOST']);

    // connection config
    $connections[$key] = new Cycle\Database\Config\MySQLDriverConfig(
        connection: new Cycle\Database\Config\MySQL\TcpConnectionConfig(
            host: $host,
            port: (int)$port,
            database: $db['DATABASE'],
            user: $db['USER'],
            password: $db['PASSWORD']
        ),
        queryCache: true
    );

    $databases[$key] = ['connection' => $key];
}

$dbal = new Cycle\Database\DatabaseManager(
    new Cycle\Database\Config\DatabaseConfig([
        'default'    => array_key_first($databases),
        'databases'  => $databases,
        'connections'=> $connections
    ])
);

// migrations
$migrationsConfig = new Cycle\Migrations\Config\MigrationConfig([
    'directory' => __DIR__ . '/../migrations/',
    'vendorDirectories' => [],
    'table' => 'migrations',
    'safe' => true
]);

$migrator = new Cycle\Migrations\Migrator(
    $migrationsConfig,
    $dbal,
    new Cycle\Migrations\FileRepository($migrationsConfig)
);

if (!is_dir($migrationsConfig->getDirectory())) {
    mkdir($migrationsConfig->getDirectory(), 0777, true);
}
$migrator->configure();

// automatically discover entities
$tokenizerConfig = new Spiral\Tokenizer\Config\TokenizerConfig(["directories" => [__DIR__ . '/../model/']]);
$tokenizer = new Spiral\Tokenizer\Tokenizer($tokenizerConfig);
$classLocator = $tokenizer->classLocator();
$locator = new Cycle\Annotated\Locator\TokenizerEntityLocator($classLocator);

$generator = [
    new Cycle\Annotated\Entities($locator),
    new Cycle\Annotated\MergeColumns(),
    new Cycle\Schema\Generator\ResetTables(),
    new Cycle\Schema\Generator\GenerateRelations(),
    new Cycle\Schema\Generator\ValidateEntities(),
    new Cycle\Schema\Generator\RenderTables(),
    new Cycle\Schema\Generator\RenderRelations(),
    new Cycle\Schema\Generator\SyncTables(),
];

$registry = new Cycle\Schema\Registry($dbal);
$schema = (new Cycle\Schema\Compiler())->compile($registry, $generator);

$migrator->run();
