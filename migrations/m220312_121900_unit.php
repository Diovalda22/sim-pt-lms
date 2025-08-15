<?php

use yii\db\Migration;

/**
 * Class m220312_121900_unit
 */
class m220312_121900_unit extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('unit', [
            'id'=>$this->primaryKey(),
            'name'=>$this->char(200)
        ]);

        $this->addColumn('product', 'unit_id', $this->integer()->null());

        $this->addForeignKey(
            'fk-product-unit_id',
            'product',
            'unit_id',
            'unit',
            'id',
            'SET NUll',
            'CASCADE'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220312_121900_unit cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_121900_unit cannot be reverted.\n";

        return false;
    }
    */
}
