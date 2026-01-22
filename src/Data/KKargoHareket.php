<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargoHareket extends Entity
{

    /**
     * @var KKargoPointer $Kargo
     */
    protected $Kargo = null;

    /**
     * @var KargoHareketTip $HareketTip
     */
    protected $HareketTip = null;

    /**
     * @var \DateTime $HareketTar
     */
    protected $HareketTar = null;

    /**
     * @var KAracSeferAyakPointer $AracSeferAyak
     */
    protected $AracSeferAyak = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KAracKaraPointer $Arac
     */
    protected $Arac = null;

    /**
     * @var KAracSeferPointer $AracSefer
     */
    protected $AracSefer = null;

    /**
     * @var KKargoTeslimatPointer $KargoTeslimat
     */
    protected $KargoTeslimat = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var KargoHareketKaynak $HareketKaynak
     */
    protected $HareketKaynak = null;

    /**
     * @var int $IslemNo
     */
    protected $IslemNo = null;

    /**
     * @var int $RotaNo
     */
    protected $RotaNo = null;

    /**
     * @var KPersonelPointer $Kurye
     */
    protected $Kurye = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KargoHareketTip $HareketTip
     * @param \DateTime $HareketTar
     * @param KargoHareketKaynak $HareketKaynak
     * @param int $IslemNo
     * @param int $RotaNo
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $HareketTip, \DateTime $HareketTar, $HareketKaynak, $IslemNo, $RotaNo)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->HareketTip = $HareketTip;
      $this->HareketTar = $HareketTar->format(\DateTime::ATOM);
      $this->HareketKaynak = $HareketKaynak;
      $this->IslemNo = $IslemNo;
      $this->RotaNo = $RotaNo;
    }

    /**
     * @return KKargoPointer
     */
    public function getKargo()
    {
      return $this->Kargo;
    }

    /**
     * @param KKargoPointer $Kargo
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setKargo($Kargo)
    {
      $this->Kargo = $Kargo;
      return $this;
    }

    /**
     * @return KargoHareketTip
     */
    public function getHareketTip()
    {
      return $this->HareketTip;
    }

    /**
     * @param KargoHareketTip $HareketTip
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setHareketTip($HareketTip)
    {
      $this->HareketTip = $HareketTip;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getHareketTar()
    {
      if ($this->HareketTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->HareketTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $HareketTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setHareketTar(\DateTime $HareketTar)
    {
      $this->HareketTar = $HareketTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KAracSeferAyakPointer
     */
    public function getAracSeferAyak()
    {
      return $this->AracSeferAyak;
    }

    /**
     * @param KAracSeferAyakPointer $AracSeferAyak
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setAracSeferAyak($AracSeferAyak)
    {
      $this->AracSeferAyak = $AracSeferAyak;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getArac()
    {
      return $this->Arac;
    }

    /**
     * @param KAracKaraPointer $Arac
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setArac($Arac)
    {
      $this->Arac = $Arac;
      return $this;
    }

    /**
     * @return KAracSeferPointer
     */
    public function getAracSefer()
    {
      return $this->AracSefer;
    }

    /**
     * @param KAracSeferPointer $AracSefer
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setAracSefer($AracSefer)
    {
      $this->AracSefer = $AracSefer;
      return $this;
    }

    /**
     * @return KKargoTeslimatPointer
     */
    public function getKargoTeslimat()
    {
      return $this->KargoTeslimat;
    }

    /**
     * @param KKargoTeslimatPointer $KargoTeslimat
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setKargoTeslimat($KargoTeslimat)
    {
      $this->KargoTeslimat = $KargoTeslimat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return KargoHareketKaynak
     */
    public function getHareketKaynak()
    {
      return $this->HareketKaynak;
    }

    /**
     * @param KargoHareketKaynak $HareketKaynak
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setHareketKaynak($HareketKaynak)
    {
      $this->HareketKaynak = $HareketKaynak;
      return $this;
    }

    /**
     * @return int
     */
    public function getIslemNo()
    {
      return $this->IslemNo;
    }

    /**
     * @param int $IslemNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setIslemNo($IslemNo)
    {
      $this->IslemNo = $IslemNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getRotaNo()
    {
      return $this->RotaNo;
    }

    /**
     * @param int $RotaNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setRotaNo($RotaNo)
    {
      $this->RotaNo = $RotaNo;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getKurye()
    {
      return $this->Kurye;
    }

    /**
     * @param KPersonelPointer $Kurye
     * @return \FurkanMeclis\SuratKargo\Data\KKargoHareket
     */
    public function setKurye($Kurye)
    {
      $this->Kurye = $Kurye;
      return $this;
    }

}
