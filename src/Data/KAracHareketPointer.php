<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracHareketPointer extends Pointer
{

    /**
     * @var KAracHareket $Value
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
     * @return KAracHareket
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAracHareket $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAracHareketPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
