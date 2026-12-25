<?php 
declare(strict_types=1);
function loadClass(string $class): void
{

      if (!str_starts_with($class, 'App\\')) {
          return;
      }
      
      //str_replace(search, replace, subject);
      // \\ => backslashes

      $file = __DIR__ . '/app/' . str_replace('\\', '/', str_replace('App\\', '', $class)). '.php';
      if(file_exists($file)) {
            require_once $file;
      }
}


// php Autoloading mechanism
spl_autoload_register('loadClass');

$config = require __DIR__ . '/config/database.php';

$database = new App\Core\Database($config);

return $database->getConnection();


?>