<?php

namespace FurkanMeclis\SuratKargo\Data;

class KCariMailPointer extends Pointer
{

    /**
     * @var KCariMail $Value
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
     * @return KCariMail
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KCariMail $Value
     * @return \FurkanMeclis\SuratKargo\Data\KCariMailPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
