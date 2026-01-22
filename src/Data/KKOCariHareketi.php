<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKOCariHareketi extends Entity
{

    /**
     * @var KCariPointer $Cari
     */
    protected $Cari = null;

    /**
     * @var KPOdemeCariHareketSebebi $HareketSebebi
     */
    protected $HareketSebebi = null;

    /**
     * @var int $EvrakObjId
     */
    protected $EvrakObjId = null;

    /**
     * @var DovizliTutar $Borc
     */
    protected $Borc = null;

    /**
     * @var DovizliTutar $Alacak
     */
    protected $Alacak = null;

    /**
     * @var string $EvrakNo
     */
    protected $EvrakNo = null;

    /**
     * @var \DateTime $Tarih
     */
    protected $Tarih = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var int $TahsilatEvrakObjId
     */
    protected $TahsilatEvrakObjId = null;

    /**
     * @var KEvrakTuru $EvrakTuru
     */
    protected $EvrakTuru = null;

    /**
     * @var string $TahsilatTipi
     */
    protected $TahsilatTipi = null;

    /**
     * @var BankaHesabiPointer $BankaHesabi
     */
    protected $BankaHesabi = null;

    /**
     * @var EvrakGonderimSekli $EvrakGonderimSekli
     */
    protected $EvrakGonderimSekli = null;

    /**
     * @var KKOTaksitPointer $KOTaksit
     */
    protected $KOTaksit = null;

    /**
     * @var string $SeriNo
     */
    protected $SeriNo = null;

    /**
     * @var float $SiraNo
     */
    protected $SiraNo = null;

    /**
     * @var \DateTime $EvrakTarihi
     */
    protected $EvrakTarihi = null;

    /**
     * @var string $IBAN
     */
    protected $IBAN = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KPOdemeCariHareketSebebi $HareketSebebi
     * @param int $EvrakObjId
     * @param \DateTime $Tarih
     * @param int $TahsilatEvrakObjId
     * @param KEvrakTuru $EvrakTuru
     * @param EvrakGonderimSekli $EvrakGonderimSekli
     * @param float $SiraNo
     * @param \DateTime $EvrakTarihi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $HareketSebebi, $EvrakObjId, \DateTime $Tarih, $TahsilatEvrakObjId, $EvrakTuru, $EvrakGonderimSekli, $SiraNo, \DateTime $EvrakTarihi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->HareketSebebi = $HareketSebebi;
      $this->EvrakObjId = $EvrakObjId;
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
      $this->TahsilatEvrakObjId = $TahsilatEvrakObjId;
      $this->EvrakTuru = $EvrakTuru;
      $this->EvrakGonderimSekli = $EvrakGonderimSekli;
      $this->SiraNo = $SiraNo;
      $this->EvrakTarihi = $EvrakTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return KCariPointer
     */
    public function getCari()
    {
      return $this->Cari;
    }

    /**
     * @param KCariPointer $Cari
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setCari($Cari)
    {
      $this->Cari = $Cari;
      return $this;
    }

    /**
     * @return KPOdemeCariHareketSebebi
     */
    public function getHareketSebebi()
    {
      return $this->HareketSebebi;
    }

    /**
     * @param KPOdemeCariHareketSebebi $HareketSebebi
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setHareketSebebi($HareketSebebi)
    {
      $this->HareketSebebi = $HareketSebebi;
      return $this;
    }

    /**
     * @return int
     */
    public function getEvrakObjId()
    {
      return $this->EvrakObjId;
    }

    /**
     * @param int $EvrakObjId
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setEvrakObjId($EvrakObjId)
    {
      $this->EvrakObjId = $EvrakObjId;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getBorc()
    {
      return $this->Borc;
    }

    /**
     * @param DovizliTutar $Borc
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setBorc($Borc)
    {
      $this->Borc = $Borc;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getAlacak()
    {
      return $this->Alacak;
    }

    /**
     * @param DovizliTutar $Alacak
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setAlacak($Alacak)
    {
      $this->Alacak = $Alacak;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakNo()
    {
      return $this->EvrakNo;
    }

    /**
     * @param string $EvrakNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setEvrakNo($EvrakNo)
    {
      $this->EvrakNo = $EvrakNo;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTarih()
    {
      if ($this->Tarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Tarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Tarih
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setTarih(\DateTime $Tarih)
    {
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSubePointer $Sube
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return int
     */
    public function getTahsilatEvrakObjId()
    {
      return $this->TahsilatEvrakObjId;
    }

    /**
     * @param int $TahsilatEvrakObjId
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setTahsilatEvrakObjId($TahsilatEvrakObjId)
    {
      $this->TahsilatEvrakObjId = $TahsilatEvrakObjId;
      return $this;
    }

    /**
     * @return KEvrakTuru
     */
    public function getEvrakTuru()
    {
      return $this->EvrakTuru;
    }

    /**
     * @param KEvrakTuru $EvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setEvrakTuru($EvrakTuru)
    {
      $this->EvrakTuru = $EvrakTuru;
      return $this;
    }

    /**
     * @return string
     */
    public function getTahsilatTipi()
    {
      return $this->TahsilatTipi;
    }

    /**
     * @param string $TahsilatTipi
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setTahsilatTipi($TahsilatTipi)
    {
      $this->TahsilatTipi = $TahsilatTipi;
      return $this;
    }

    /**
     * @return BankaHesabiPointer
     */
    public function getBankaHesabi()
    {
      return $this->BankaHesabi;
    }

    /**
     * @param BankaHesabiPointer $BankaHesabi
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setBankaHesabi($BankaHesabi)
    {
      $this->BankaHesabi = $BankaHesabi;
      return $this;
    }

    /**
     * @return EvrakGonderimSekli
     */
    public function getEvrakGonderimSekli()
    {
      return $this->EvrakGonderimSekli;
    }

    /**
     * @param EvrakGonderimSekli $EvrakGonderimSekli
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setEvrakGonderimSekli($EvrakGonderimSekli)
    {
      $this->EvrakGonderimSekli = $EvrakGonderimSekli;
      return $this;
    }

    /**
     * @return KKOTaksitPointer
     */
    public function getKOTaksit()
    {
      return $this->KOTaksit;
    }

    /**
     * @param KKOTaksitPointer $KOTaksit
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setKOTaksit($KOTaksit)
    {
      $this->KOTaksit = $KOTaksit;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeriNo()
    {
      return $this->SeriNo;
    }

    /**
     * @param string $SeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setSeriNo($SeriNo)
    {
      $this->SeriNo = $SeriNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getSiraNo()
    {
      return $this->SiraNo;
    }

    /**
     * @param float $SiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setSiraNo($SiraNo)
    {
      $this->SiraNo = $SiraNo;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEvrakTarihi()
    {
      if ($this->EvrakTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EvrakTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EvrakTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setEvrakTarihi(\DateTime $EvrakTarihi)
    {
      $this->EvrakTarihi = $EvrakTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getIBAN()
    {
      return $this->IBAN;
    }

    /**
     * @param string $IBAN
     * @return \FurkanMeclis\SuratKargo\Data\KKOCariHareketi
     */
    public function setIBAN($IBAN)
    {
      $this->IBAN = $IBAN;
      return $this;
    }

}
