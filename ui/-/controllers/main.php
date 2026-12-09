<?php namespace ss\components\files\ui\controllers;

class Main extends \Controller
{
    private $pivot;

    private $pivotXPack;

    private $pivotData;

    public function __create()
    {
        if ($this->pivot = $this->unpackModel('pivot')) {
            $this->instance_($this->pivot->cat_id);

            $this->pivotXPack = xpack_model($this->pivot);
            $this->pivotData = _j($this->pivot->data);
        } else {
            $this->lock();
        }
    }

    public function pivotData($path = false)
    {
        return ap($this->pivotData, $path);
    }

    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $files = $this->pivot->morphMany(\std\files\models\File::class, 'target')->orderBy('position')->get();

        foreach ($files as $file) {
            $v->assign('file', [
                'NAME'       => $file->name, PATHINFO_FILENAME,
                'URL'        => abs_url('files', $file->sha1, $file->name),
                'ICON_CLASS' => 'fiv-sqo fiv-icon-' . $file->ext
            ]);

            if ($description = $file->description) {
                $v->assign('file/description', [
                    'CONTENT' => $description
                ]);
            }
        }

        $this->css();

        $this->c('\css\fileIconVectors~:load');

        $this->c('\plugins\cssElementQueries~:load');

        return $v;
    }
}
