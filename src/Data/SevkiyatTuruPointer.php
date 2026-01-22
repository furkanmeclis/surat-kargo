<?php

namespace FurkanMeclis\SuratKargo\Data;

class SevkiyatTuruPointer extends Pointer
{

    /**
     * @var SevkiyatTuru $Value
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
     * @return SevkiyatTuru
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param SevkiyatTuru $Value
     * @return \FurkanMeclis\SuratKargo\Data\SevkiyatTuruPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
