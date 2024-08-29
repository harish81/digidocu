<?php

namespace App\Observers;

use App\File;

class FileObserver
{
    /**
     * Handle the file "created" event.
     *
     * @param File $file
     * @return void
     */
    public function created(File $file): void
    {
        $doc = $file->document;
        $doc->updated_at = now();
        $doc->save();
    }

    /**
     * Handle the file "updated" event.
     *
     * @param File $file
     * @return void
     */
    public function updated(File $file): void
    {
        //
    }

    /**
     * Handle the file "deleted" event.
     *
     * @param File $file
     * @return void
     */
    public function deleted(File $file): void
    {
        $doc = $file->document;
        $doc->updated_at = now();
        $doc->save();
    }

    /**
     * Handle the file "restored" event.
     *
     * @param File $file
     * @return void
     */
    public function restored(File $file): void
    {
        //
    }

    /**
     * Handle the file "force deleted" event.
     *
     * @param File $file
     * @return void
     */
    public function forceDeleted(File $file): void
    {
        //
    }
}
