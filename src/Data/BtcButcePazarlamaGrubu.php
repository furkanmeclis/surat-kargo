<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcButcePazarlamaGrubu extends SerendipEntity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi $IsYeriBolgeleri
     */
    protected $IsYeriBolgeleri = null;

    /**
     * @var BtcBMTPointer $PazarlamaYoneticisi
     */
    protected $PazarlamaYoneticisi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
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
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubu
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdi()
    {
      return $this->Adi;
    }

    /**
     * @param string $Adi
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubu
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubu
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi
     */
    public function getIsYeriBolgeleri()
    {
      return $this->IsYeriBolgeleri;
    }

    /**
     * @param ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi $IsYeriBolgeleri
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubu
     */
    public function setIsYeriBolgeleri($IsYeriBolgeleri)
    {
      $this->IsYeriBolgeleri = $IsYeriBolgeleri;
      return $this;
    }

    /**
     * @return BtcBMTPointer
     */
    public function getPazarlamaYoneticisi()
    {
      return $this->PazarlamaYoneticisi;
    }

    /**
     * @param BtcBMTPointer $PazarlamaYoneticisi
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubu
     */
    public function setPazarlamaYoneticisi($PazarlamaYoneticisi)
    {
      $this->PazarlamaYoneticisi = $PazarlamaYoneticisi;
      return $this;
    }

}
