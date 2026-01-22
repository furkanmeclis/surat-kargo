<?php

namespace FurkanMeclis\SuratKargo\Data;

class KVergiDairesiPointer extends Pointer
{

    /**
     * @var KVergiDairesi $Value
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
     * @return KVergiDairesi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KVergiDairesi $Value
     * @return \FurkanMeclis\SuratKargo\Data\KVergiDairesiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
