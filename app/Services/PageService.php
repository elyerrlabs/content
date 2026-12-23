<?php

namespace Content\App\Services;

use Illuminate\Support\Facades\File; 

final class PageService
{
    /**
     * real path
     * @var string
     */
    protected $realPath;

    /**
     * Repository
     * @var string
     */
    protected $repository;


    /**
     * Construct
     *  
     */
    public function __construct()
    {
        $this->repository = __DIR__ . "/../../resources/views/schemas"; 
        $this->realPath = base_path('resources/views/pages');

        $this->createBaseDirectory();
    }

    /**
     * Create a base directory
     * @return void
     */
    private function createBaseDirectory()
    {
        $root = base_path('resources/views');
        $layouts = "$root/pages/layouts"; 

        if (!is_dir($layouts)) {
            mkdir($layouts, 0750, true);
        } 
    } 

    public function getRealPath()
    {
        return $this->realPath;
    }  
   
    /**
     * Update file
     * @param string $path
     * @param   $content
     * @return void
     */
    public function updateFile(string $path, $content)
    {
        if (file_exists($path)) {
            File::put($path, $content);
        }
    }

    /**
     * Load layouts
     * @param string $name
     * @return bool|string
     */
    public function loadLayout(string $name)
    {
        return file_get_contents($this->loadLayoutPath($name));
    }

    /**
     * Load schema.blade.php path 
     * @param string $name
     * @return string
     */
    public function loadLayoutPath(string $name)
    {

        $schema = __DIR__ . "/../../resources/views/schemas/$name.blade.php";

        $path = rtrim($this->realPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "layouts" . DIRECTORY_SEPARATOR . $name . '.blade.php';

        if (!file_exists($path)) {
            copy($schema, $path);
        }

        return $path;
    }

    /**
     * Index pages
     * @return void
     */
    
    /**
     * Copy files
     * @return void
     */
    public function copyFiles()
    {
        $scanDir = scandir($this->repository);

        foreach ($scanDir as $key => $file) {
            if (in_array($file, ['.', '..'])) {
                continue;
            }

            $repo = $this->repository . "/$file";
            $target = $this->realPath . "/layouts/$file";

            if (!file_exists($target)) {
                copy($repo, $target);
            }
        }
    }
}
