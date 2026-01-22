<?php

namespace FurkanMeclis\SuratKargo\Data;

class Sirket extends Entity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Unvani
     */
    protected $Unvani = null;

    /**
     * @var string $KisaAdi
     */
    protected $KisaAdi = null;

    /**
     * @var boolean $IsArchive
     */
    protected $IsArchive = null;

    /**
     * @var string $VergiDairesi
     */
    protected $VergiDairesi = null;

    /**
     * @var string $VergiNo
     */
    protected $VergiNo = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $IsArchive
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $IsArchive)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->IsArchive = $IsArchive;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getUnvani()
    {
      return $this->Unvani;
    }

    /**
     * @param string $Unvani
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setUnvani($Unvani)
    {
      $this->Unvani = $Unvani;
      return $this;
    }

    /**
     * @return string
     */
    public function getKisaAdi()
    {
      return $this->KisaAdi;
    }

    /**
     * @param string $KisaAdi
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setKisaAdi($KisaAdi)
    {
      $this->KisaAdi = $KisaAdi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsArchive()
    {
      return $this->IsArchive;
    }

    /**
     * @param boolean $IsArchive
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setIsArchive($IsArchive)
    {
      $this->IsArchive = $IsArchive;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiDairesi()
    {
      return $this->VergiDairesi;
    }

    /**
     * @param string $VergiDairesi
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setVergiDairesi($VergiDairesi)
    {
      $this->VergiDairesi = $VergiDairesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiNo()
    {
      return $this->VergiNo;
    }

    /**
     * @param string $VergiNo
     * @return \FurkanMeclis\SuratKargo\Data\Sirket
     */
    public function setVergiNo($VergiNo)
    {
      $this->VergiNo = $VergiNo;
      return $this;
    }

}
