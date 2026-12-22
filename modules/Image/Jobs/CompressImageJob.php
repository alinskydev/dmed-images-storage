<?php

namespace Modules\Image\Jobs;

use App\Base\Job;
use Illuminate\Support\Facades\Log;
use Modules\Image\Models\Image;

class CompressImageJob extends Job
{
    public function __construct(
        private int $imageId,
    ) {
        parent::__construct();
        $this->queue = 'image';
    }

    public function handle(): void
    {
        $image = $this->image();

        if (!$image) return;

        try {
            $image->getService()->compress();
        } catch (\Throwable $e) {
            $this->fail($e);
            Log::error($e->getMessage(), ['exception' => $e]);

            $image->getService()->markFailed();
        }
    }

    private function image(): ?Image
    {
        return Image::query()
            ->where('user_id', $this->userId)
            ->whereKey($this->imageId)
            ->first();
    }
}
