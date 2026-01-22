<?php

namespace FurkanMeclis\SuratKargo\Data;

class YetkiPointer extends Pointer
{

    /**
     * @var Yetki $Value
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
     * @return Yetki
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Yetki $Value
     * @return \FurkanMeclis\SuratKargo\Data\YetkiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
