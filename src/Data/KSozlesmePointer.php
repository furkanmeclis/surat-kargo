<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSozlesmePointer extends Pointer
{

    /**
     * @var KSozlesme $Value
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
     * @return KSozlesme
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KSozlesme $Value
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesmePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
