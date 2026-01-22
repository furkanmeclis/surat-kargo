<?php

namespace FurkanMeclis\SuratKargo\Data;

class OdemePlaniSatiri extends SerendipEntity
{

    /**
     * @var string $Formul
     */
    protected $Formul = null;

    /**
     * @var string $Kosul
     */
    protected $Kosul = null;

    /**
     * @var int $Gun
     */
    protected $Gun = null;

    /**
     * @var int $Ay
     */
    protected $Ay = null;

    /**
     * @var int $Yil
     */
    protected $Yil = null;

    /**
     * @var OdemePlaniPointer $OdemePlani
     */
    protected $OdemePlani = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Gun
     * @param int $Ay
     * @param int $Yil
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Gun, $Ay, $Yil)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Gun = $Gun;
      $this->Ay = $Ay;
      $this->Yil = $Yil;
    }

    /**
     * @return string
     */
    public function getFormul()
    {
      return $this->Formul;
    }

    /**
     * @param string $Formul
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setFormul($Formul)
    {
      $this->Formul = $Formul;
      return $this;
    }

    /**
     * @return string
     */
    public function getKosul()
    {
      return $this->Kosul;
    }

    /**
     * @param string $Kosul
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setKosul($Kosul)
    {
      $this->Kosul = $Kosul;
      return $this;
    }

    /**
     * @return int
     */
    public function getGun()
    {
      return $this->Gun;
    }

    /**
     * @param int $Gun
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setGun($Gun)
    {
      $this->Gun = $Gun;
      return $this;
    }

    /**
     * @return int
     */
    public function getAy()
    {
      return $this->Ay;
    }

    /**
     * @param int $Ay
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setAy($Ay)
    {
      $this->Ay = $Ay;
      return $this;
    }

    /**
     * @return int
     */
    public function getYil()
    {
      return $this->Yil;
    }

    /**
     * @param int $Yil
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setYil($Yil)
    {
      $this->Yil = $Yil;
      return $this;
    }

    /**
     * @return OdemePlaniPointer
     */
    public function getOdemePlani()
    {
      return $this->OdemePlani;
    }

    /**
     * @param OdemePlaniPointer $OdemePlani
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniSatiri
     */
    public function setOdemePlani($OdemePlani)
    {
      $this->OdemePlani = $OdemePlani;
      return $this;
    }

}
