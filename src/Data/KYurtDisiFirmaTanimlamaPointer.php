<?php

namespace FurkanMeclis\SuratKargo\Data;

class KYurtDisiFirmaTanimlamaPointer extends Pointer
{

    /**
     * @var KYurtDisiFirmaTanimlama $Value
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
     * @return KYurtDisiFirmaTanimlama
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KYurtDisiFirmaTanimlama $Value
     * @return \FurkanMeclis\SuratKargo\Data\KYurtDisiFirmaTanimlamaPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
