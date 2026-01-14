<?php namespace app\Service;

class DownloadService
{
    private string $url = "https://test.3it.cz/data/json";

    public function download()
    {
        $content = @file_get_contents($this->url);

        if($content === false)
        {
            throw new \RuntimeException('Nepodařilo se stáhnout data');
        }

        $data = json_decode($content, true);

        if(!is_array($data))
        {
            throw new \RuntimeException('Stažená data nejsou validní JSON');
        }

        return $data;
    }
}