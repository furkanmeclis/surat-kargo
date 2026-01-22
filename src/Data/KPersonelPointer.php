<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPersonelPointer extends Pointer
{

    /**
     * @var KullaniciPointer $Kullanici
     */
    protected $Kullanici = null;

    /**
     * @var KPersonel $Value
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
     * @return KullaniciPointer
     */
    public function getKullanici()
    {
      return $this->Kullanici;
    }

    /**
     * @param KullaniciPointer $Kullanici
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelPointer
     */
    public function setKullanici($Kullanici)
    {
      $this->Kullanici = $Kullanici;
      return $this;
    }

    /**
     * @return KPersonel
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KPersonel $Value
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
