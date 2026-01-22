<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracSeferAyakPointer extends Pointer
{

    /**
     * @var KAracSeferAyak $Value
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
     * @return KAracSeferAyak
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAracSeferAyak $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyakPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
