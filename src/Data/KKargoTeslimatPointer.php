<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargoTeslimatPointer extends Pointer
{

    /**
     * @var KKargoTeslimat $Value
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
     * @return KKargoTeslimat
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KKargoTeslimat $Value
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimatPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
