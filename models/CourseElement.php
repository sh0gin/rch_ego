<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "course_element".
 *
 * @property int $id
 * @property int $course_id
 * @property string|null $content_url
 * @property string|null $file_url
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $x
 * @property string|null $y
 * @property string|null $styles
 * @property string $title
 *
 * @property Course $course
 * @property UserElementProgress[] $userElementProgresses
 * @property User[] $users
 */
class CourseElement extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course_element';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content_url', 'file_url', 'x', 'y', 'styles'], 'default', 'value' => null],
            [['course_id', 'title'], 'required'],
            [['course_id'], 'integer'],
            [['content_url', 'file_url'], 'string'],
            [['created_at', 'updated_at', 'styles'], 'safe'],
            [['x', 'y', 'title'], 'string', 'max' => 255],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'course_id' => 'Course ID',
            'content_url' => 'Content Url',
            'file_url' => 'File Url',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'x' => 'X',
            'y' => 'Y',
            'styles' => 'Styles',
            'title' => 'Title',
        ];
    }

    /**
     * Gets query for [[Course]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    /**
     * Gets query for [[UserElementProgresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserElementProgresses()
    {
        return $this->hasMany(UserElementProgress::class, ['element_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])->viaTable('user_element_progress', ['element_id' => 'id']);
    }

}
