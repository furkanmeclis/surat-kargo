<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariFisiSatiri extends SerendipEntity
{

    /**
     * @var CariHesabiPointer $Cari
     */
    protected $Cari = null;

    /**
     * @var CariHesabiPointer $KarsiCari
     */
    protected $KarsiCari = null;

    /**
     * @var KasaHesabiPointer $KarsiKasa
     */
    protected $KarsiKasa = null;

    /**
     * @var DovizliTutar $Borc
     */
    protected $Borc = null;

    /**
     * @var DovizliTutar $Alacak
     */
    protected $Alacak = null;

    /**
     * @var OdemePlaniPointer $AlacakSatirPlani
     */
    protected $AlacakSatirPlani = null;

    /**
     * @var OdemePlaniPointer $SatirPlani
     */
    protected $SatirPlani = null;

    /**
     * @var NesneGrubu $SatirGrubu
     */
    protected $SatirGrubu = null;

    /**
     * @var string $MakbuzNo
     */
    protected $MakbuzNo = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var DovizTuruPointer $KurFarkiDovizi
     */
    protected $KurFarkiDovizi = null;

    /**
     * @var float $KdvOrani
     */
    protected $KdvOrani = null;

    /**
     * @var DovizliTutar $KdvTutari
     */
    protected $KdvTutari = null;

    /**
     * @var boolean $KDVDahilMi
     */
    protected $KDVDahilMi = null;

    /**
     * @var EvrakIslemTuruPointer $Islem
     */
    protected $Islem = null;

    /**
     * @var CariFisiPointer $CariFisi
     */
    protected $CariFisi = null;

    /**
     * @var IsYeriPointer $BorcIsyeri
     */
    protected $BorcIsyeri = null;

    /**
     * @var IsYeriPointer $AlacakIsyeri
     */
    protected $AlacakIsyeri = null;

    /**
     * @var PYProjePointer $IlgiliProje
     */
    protected $IlgiliProje = null;

    /**
     * @var SatisFaturasiPointer $SatisFaturasi
     */
    protected $SatisFaturasi = null;

    /**
     * @var ArrayOfCariFisiIlgiliAlimEvragi $IlgiliAlimEvraklari
     */
    protected $IlgiliAlimEvraklari = null;

    /**
     * @var DovizliTutar $OdemeTalepFormundaKullanilanTutar
     */
    protected $OdemeTalepFormundaKullanilanTutar = null;

    /**
     * @var int $IlgiliOdemeTalepFormuSatirObjId
     */
    protected $IlgiliOdemeTalepFormuSatirObjId = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $KdvOrani
     * @param boolean $KDVDahilMi
     * @param int $IlgiliOdemeTalepFormuSatirObjId
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KdvOrani, $KDVDahilMi, $IlgiliOdemeTalepFormuSatirObjId)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->KdvOrani = $KdvOrani;
      $this->KDVDahilMi = $KDVDahilMi;
      $this->IlgiliOdemeTalepFormuSatirObjId = $IlgiliOdemeTalepFormuSatirObjId;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCari()
    {
      return $this->Cari;
    }

    /**
     * @param CariHesabiPointer $Cari
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setCari($Cari)
    {
      $this->Cari = $Cari;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getKarsiCari()
    {
      return $this->KarsiCari;
    }

    /**
     * @param CariHesabiPointer $KarsiCari
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKarsiCari($KarsiCari)
    {
      $this->KarsiCari = $KarsiCari;
      return $this;
    }

    /**
     * @return KasaHesabiPointer
     */
    public function getKarsiKasa()
    {
      return $this->KarsiKasa;
    }

    /**
     * @param KasaHesabiPointer $KarsiKasa
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKarsiKasa($KarsiKasa)
    {
      $this->KarsiKasa = $KarsiKasa;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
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
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setAlacak($Alacak)
    {
      $this->Alacak = $Alacak;
      return $this;
    }

    /**
     * @return OdemePlaniPointer
     */
    public function getAlacakSatirPlani()
    {
      return $this->AlacakSatirPlani;
    }

    /**
     * @param OdemePlaniPointer $AlacakSatirPlani
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setAlacakSatirPlani($AlacakSatirPlani)
    {
      $this->AlacakSatirPlani = $AlacakSatirPlani;
      return $this;
    }

    /**
     * @return OdemePlaniPointer
     */
    public function getSatirPlani()
    {
      return $this->SatirPlani;
    }

    /**
     * @param OdemePlaniPointer $SatirPlani
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setSatirPlani($SatirPlani)
    {
      $this->SatirPlani = $SatirPlani;
      return $this;
    }

    /**
     * @return NesneGrubu
     */
    public function getSatirGrubu()
    {
      return $this->SatirGrubu;
    }

    /**
     * @param NesneGrubu $SatirGrubu
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setSatirGrubu($SatirGrubu)
    {
      $this->SatirGrubu = $SatirGrubu;
      return $this;
    }

    /**
     * @return string
     */
    public function getMakbuzNo()
    {
      return $this->MakbuzNo;
    }

    /**
     * @param string $MakbuzNo
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setMakbuzNo($MakbuzNo)
    {
      $this->MakbuzNo = $MakbuzNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getKurFarkiDovizi()
    {
      return $this->KurFarkiDovizi;
    }

    /**
     * @param DovizTuruPointer $KurFarkiDovizi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKurFarkiDovizi($KurFarkiDovizi)
    {
      $this->KurFarkiDovizi = $KurFarkiDovizi;
      return $this;
    }

    /**
     * @return float
     */
    public function getKdvOrani()
    {
      return $this->KdvOrani;
    }

    /**
     * @param float $KdvOrani
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKdvOrani($KdvOrani)
    {
      $this->KdvOrani = $KdvOrani;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getKdvTutari()
    {
      return $this->KdvTutari;
    }

    /**
     * @param DovizliTutar $KdvTutari
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKdvTutari($KdvTutari)
    {
      $this->KdvTutari = $KdvTutari;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKDVDahilMi()
    {
      return $this->KDVDahilMi;
    }

    /**
     * @param boolean $KDVDahilMi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setKDVDahilMi($KDVDahilMi)
    {
      $this->KDVDahilMi = $KDVDahilMi;
      return $this;
    }

    /**
     * @return EvrakIslemTuruPointer
     */
    public function getIslem()
    {
      return $this->Islem;
    }

    /**
     * @param EvrakIslemTuruPointer $Islem
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setIslem($Islem)
    {
      $this->Islem = $Islem;
      return $this;
    }

    /**
     * @return CariFisiPointer
     */
    public function getCariFisi()
    {
      return $this->CariFisi;
    }

    /**
     * @param CariFisiPointer $CariFisi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setCariFisi($CariFisi)
    {
      $this->CariFisi = $CariFisi;
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getBorcIsyeri()
    {
      return $this->BorcIsyeri;
    }

    /**
     * @param IsYeriPointer $BorcIsyeri
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setBorcIsyeri($BorcIsyeri)
    {
      $this->BorcIsyeri = $BorcIsyeri;
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getAlacakIsyeri()
    {
      return $this->AlacakIsyeri;
    }

    /**
     * @param IsYeriPointer $AlacakIsyeri
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setAlacakIsyeri($AlacakIsyeri)
    {
      $this->AlacakIsyeri = $AlacakIsyeri;
      return $this;
    }

    /**
     * @return PYProjePointer
     */
    public function getIlgiliProje()
    {
      return $this->IlgiliProje;
    }

    /**
     * @param PYProjePointer $IlgiliProje
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setIlgiliProje($IlgiliProje)
    {
      $this->IlgiliProje = $IlgiliProje;
      return $this;
    }

    /**
     * @return SatisFaturasiPointer
     */
    public function getSatisFaturasi()
    {
      return $this->SatisFaturasi;
    }

    /**
     * @param SatisFaturasiPointer $SatisFaturasi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setSatisFaturasi($SatisFaturasi)
    {
      $this->SatisFaturasi = $SatisFaturasi;
      return $this;
    }

    /**
     * @return ArrayOfCariFisiIlgiliAlimEvragi
     */
    public function getIlgiliAlimEvraklari()
    {
      return $this->IlgiliAlimEvraklari;
    }

    /**
     * @param ArrayOfCariFisiIlgiliAlimEvragi $IlgiliAlimEvraklari
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setIlgiliAlimEvraklari($IlgiliAlimEvraklari)
    {
      $this->IlgiliAlimEvraklari = $IlgiliAlimEvraklari;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getOdemeTalepFormundaKullanilanTutar()
    {
      return $this->OdemeTalepFormundaKullanilanTutar;
    }

    /**
     * @param DovizliTutar $OdemeTalepFormundaKullanilanTutar
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setOdemeTalepFormundaKullanilanTutar($OdemeTalepFormundaKullanilanTutar)
    {
      $this->OdemeTalepFormundaKullanilanTutar = $OdemeTalepFormundaKullanilanTutar;
      return $this;
    }

    /**
     * @return int
     */
    public function getIlgiliOdemeTalepFormuSatirObjId()
    {
      return $this->IlgiliOdemeTalepFormuSatirObjId;
    }

    /**
     * @param int $IlgiliOdemeTalepFormuSatirObjId
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiri
     */
    public function setIlgiliOdemeTalepFormuSatirObjId($IlgiliOdemeTalepFormuSatirObjId)
    {
      $this->IlgiliOdemeTalepFormuSatirObjId = $IlgiliOdemeTalepFormuSatirObjId;
      return $this;
    }

}
