<?php

namespace App\Foundation;

class Application extends \Illuminate\Foundation\Application
{
    /** Resolve shared view and asset sources from the frontend directory. */
    public function resourcePath($path = '')
    {
        return $this->joinPaths(dirname($this->basePath()).'/frontend/resources', $path);
    }
}
