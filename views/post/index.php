<?php
/** @var yii\web\View $this */

use yii\helpers\Url;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div class="row">
        <div class="col-sm-3"></div>
                <div class="col-sm-6">

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>
                            <?php foreach($data as $val){?>
                                <tr>
                                    <td><?= $val['post_id'] ?></td>
                                    <td><?= $val['title'] ?></td>
                                    <td><?= $val['content'] ?></td>

                                    <td>
                                        <a class="btn btn-primary" href="<?= Url::toRoute(['update','id'=>$val['post_id']]) ?>">Edit</a>
                                         <a onclick="return confirm('Are you sure?')" class="btn btn-danger" href="<?= Url::toRoute(['delete','id'=>$val['post_id']]) ?>">Delete</a>
                                            <a class="btn btn-primary" href="<?= Url::toRoute(['update','id'=>$val['post_id']]) ?>">Update</a>
                                    </td>

                                </tr>
                            <?php }?>

                        </tbody>
                    </table>

                </div>
        <div class="col-sm-3"></div>

    </div>

</body>
</html>