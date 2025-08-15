<?php

use yii\db\Migration;

/**
 * Class m240707_032033_po_pemesan
 */
class m240707_032033_po_pemesan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('purchase_order', 'pemesan', $this->string()->after('contact_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240707_032033_po_pemesan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240707_032033_po_pemesan cannot be reverted.\n";

        return false;
    }
    */
}
