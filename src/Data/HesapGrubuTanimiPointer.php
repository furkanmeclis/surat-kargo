<?php

namespace FurkanMeclis\SuratKargo\Data;

class HesapGrubuTanimiPointer extends Pointer
{

    /**
     * @var HesapGrubuTanimi $Value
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
     * @return HesapGrubuTanimi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param HesapGrubuTanimi $Value
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
