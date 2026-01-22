<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracKaraPointer extends Pointer
{

    /**
     * @var KAracKara $Value
     */
    protected $Value = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState, $ObjId);
    }

    /**
     * @return KAracKara
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAracKara $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAracKaraPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
