<?php

namespace FurkanMeclis\SuratKargo\Data;

class KMesafeDerecePointer extends Pointer
{

    /**
     * @var KMesafeDerece $Value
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
     * @return KMesafeDerece
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KMesafeDerece $Value
     * @return \FurkanMeclis\SuratKargo\Data\KMesafeDerecePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
