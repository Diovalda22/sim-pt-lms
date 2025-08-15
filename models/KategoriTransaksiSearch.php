<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\KategoriTransaksi;

/**
 * KategoriTransaksiSearch represents the model behind the search form of `app\models\KategoriTransaksi`.
 */
class KategoriTransaksiSearch extends KategoriTransaksi
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'parent_id'], 'integer'],
            [['name', 'note', 'code'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $type = null)
    {
        $query = KategoriTransaksi::find();

        if($type !== null){
            $query->andWhere(['type'=>$type]);
        }

        if(isset($params['KategoriTransaksiSearch']['parent_id']) && $params['KategoriTransaksiSearch']['parent_id'] === '0'){
            $params['KategoriTransaksiSearch']['parent_id'] = null;
            $query->andWhere('parent_id IS NULL');
        }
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
            'parent_id' => $this->parent_id,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'code', $this->note])
            ->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
