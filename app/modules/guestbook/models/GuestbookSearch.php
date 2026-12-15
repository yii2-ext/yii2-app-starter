<?php declare(strict_types=1);

namespace app\modules\guestbook\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * GuestbookSearch represents the model behind the search form of `app\modules\guestbook\models\Guestbook`.
 */
class GuestbookSearch extends Guestbook
{
    public function rules(): array
    {
        return [
            [['id', 'created_at'], 'integer'],
            [['name', 'email', 'message'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     */
    public function search($params): ActiveDataProvider
    {
        $query = Guestbook::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'message', $this->message]);

        return $dataProvider;
    }
}
