<?php

namespace app\controllers;

use app\models\Posts;
use Yii;

class PostController extends \yii\web\Controller
{
    public function actionCreate()
    {
        // var_dump('hello'); return;
       $post = new Posts();

        if ($post->load(Yii::$app->request->post())) {
            // var_dump($post->title); return;
            $post->save();
            return $this->redirect(['index']);
        }
        return $this->render('create', ['model' => $post]);
    }

    public function actionIndex()
    {
        $posts = Posts::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', ['posts' => $posts]);
    }

}
