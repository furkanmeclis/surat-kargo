<?php

namespace FurkanMeclis\SuratKargo\Data;

class KTesellumEkBilgi extends Entity
{

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var int $Kutu1
     */
    protected $Kutu1 = null;

    /**
     * @var int $Kutu2
     */
    protected $Kutu2 = null;

    /**
     * @var int $Kutu3
     */
    protected $Kutu3 = null;

    /**
     * @var int $Kutu4
     */
    protected $Kutu4 = null;

    /**
     * @var int $Kutu5
     */
    protected $Kutu5 = null;

    /**
     * @var int $Kutu6
     */
    protected $Kutu6 = null;

    /**
     * @var int $Kutu7
     */
    protected $Kutu7 = null;

    /**
     * @var int $Kutu8
     */
    protected $Kutu8 = null;

    /**
     * @var int $SekizU10Tablet
     */
    protected $SekizU10Tablet = null;

    /**
     * @var int $YediU10CepTel
     */
    protected $YediU10CepTel = null;

    /**
     * @var int $UcA003LuKoli
     */
    protected $UcA003LuKoli = null;

    /**
     * @var int $Kopuk60Lik
     */
    protected $Kopuk60Lik = null;

    /**
     * @var int $LapTop
     */
    protected $LapTop = null;

    /**
     * @var int $Zarf1
     */
    protected $Zarf1 = null;

    /**
     * @var int $Zarf2
     */
    protected $Zarf2 = null;

    /**
     * @var int $Zarf3
     */
    protected $Zarf3 = null;

    /**
     * @var int $Silindir
     */
    protected $Silindir = null;

    /**
     * @var KTahsilatSecenegi $TEFTahsilatSecenegi
     */
    protected $TEFTahsilatSecenegi = null;

    /**
     * @var KargoEvetHayirSeciniz $YurtDisiSigortaOlsunmu
     */
    protected $YurtDisiSigortaOlsunmu = null;

    /**
     * @var KargoEvetHayirSeciniz $YurtDisiIhracatmi
     */
    protected $YurtDisiIhracatmi = null;

    /**
     * @var string $YurtDisiReferansDegeri
     */
    protected $YurtDisiReferansDegeri = null;

    /**
     * @var string $YurtDisiIcerikBilgisi
     */
    protected $YurtDisiIcerikBilgisi = null;

    /**
     * @var string $YurtDisiKonsimentoCiktisi
     */
    protected $YurtDisiKonsimentoCiktisi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Kutu1
     * @param int $Kutu2
     * @param int $Kutu3
     * @param int $Kutu4
     * @param int $Kutu5
     * @param int $Kutu6
     * @param int $Kutu7
     * @param int $Kutu8
     * @param int $SekizU10Tablet
     * @param int $YediU10CepTel
     * @param int $UcA003LuKoli
     * @param int $Kopuk60Lik
     * @param int $LapTop
     * @param int $Zarf1
     * @param int $Zarf2
     * @param int $Zarf3
     * @param int $Silindir
     * @param KTahsilatSecenegi $TEFTahsilatSecenegi
     * @param KargoEvetHayirSeciniz $YurtDisiSigortaOlsunmu
     * @param KargoEvetHayirSeciniz $YurtDisiIhracatmi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Kutu1, $Kutu2, $Kutu3, $Kutu4, $Kutu5, $Kutu6, $Kutu7, $Kutu8, $SekizU10Tablet, $YediU10CepTel, $UcA003LuKoli, $Kopuk60Lik, $LapTop, $Zarf1, $Zarf2, $Zarf3, $Silindir, $TEFTahsilatSecenegi, $YurtDisiSigortaOlsunmu, $YurtDisiIhracatmi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Kutu1 = $Kutu1;
      $this->Kutu2 = $Kutu2;
      $this->Kutu3 = $Kutu3;
      $this->Kutu4 = $Kutu4;
      $this->Kutu5 = $Kutu5;
      $this->Kutu6 = $Kutu6;
      $this->Kutu7 = $Kutu7;
      $this->Kutu8 = $Kutu8;
      $this->SekizU10Tablet = $SekizU10Tablet;
      $this->YediU10CepTel = $YediU10CepTel;
      $this->UcA003LuKoli = $UcA003LuKoli;
      $this->Kopuk60Lik = $Kopuk60Lik;
      $this->LapTop = $LapTop;
      $this->Zarf1 = $Zarf1;
      $this->Zarf2 = $Zarf2;
      $this->Zarf3 = $Zarf3;
      $this->Silindir = $Silindir;
      $this->TEFTahsilatSecenegi = $TEFTahsilatSecenegi;
      $this->YurtDisiSigortaOlsunmu = $YurtDisiSigortaOlsunmu;
      $this->YurtDisiIhracatmi = $YurtDisiIhracatmi;
    }

    /**
     * @return KTesellumPointer
     */
    public function getTesellum()
    {
      return $this->Tesellum;
    }

    /**
     * @param KTesellumPointer $Tesellum
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu1()
    {
      return $this->Kutu1;
    }

    /**
     * @param int $Kutu1
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu1($Kutu1)
    {
      $this->Kutu1 = $Kutu1;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu2()
    {
      return $this->Kutu2;
    }

    /**
     * @param int $Kutu2
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu2($Kutu2)
    {
      $this->Kutu2 = $Kutu2;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu3()
    {
      return $this->Kutu3;
    }

    /**
     * @param int $Kutu3
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu3($Kutu3)
    {
      $this->Kutu3 = $Kutu3;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu4()
    {
      return $this->Kutu4;
    }

    /**
     * @param int $Kutu4
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu4($Kutu4)
    {
      $this->Kutu4 = $Kutu4;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu5()
    {
      return $this->Kutu5;
    }

    /**
     * @param int $Kutu5
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu5($Kutu5)
    {
      $this->Kutu5 = $Kutu5;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu6()
    {
      return $this->Kutu6;
    }

    /**
     * @param int $Kutu6
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu6($Kutu6)
    {
      $this->Kutu6 = $Kutu6;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu7()
    {
      return $this->Kutu7;
    }

    /**
     * @param int $Kutu7
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu7($Kutu7)
    {
      $this->Kutu7 = $Kutu7;
      return $this;
    }

    /**
     * @return int
     */
    public function getKutu8()
    {
      return $this->Kutu8;
    }

    /**
     * @param int $Kutu8
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKutu8($Kutu8)
    {
      $this->Kutu8 = $Kutu8;
      return $this;
    }

    /**
     * @return int
     */
    public function getSekizU10Tablet()
    {
      return $this->SekizU10Tablet;
    }

    /**
     * @param int $SekizU10Tablet
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setSekizU10Tablet($SekizU10Tablet)
    {
      $this->SekizU10Tablet = $SekizU10Tablet;
      return $this;
    }

    /**
     * @return int
     */
    public function getYediU10CepTel()
    {
      return $this->YediU10CepTel;
    }

    /**
     * @param int $YediU10CepTel
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYediU10CepTel($YediU10CepTel)
    {
      $this->YediU10CepTel = $YediU10CepTel;
      return $this;
    }

    /**
     * @return int
     */
    public function getUcA003LuKoli()
    {
      return $this->UcA003LuKoli;
    }

    /**
     * @param int $UcA003LuKoli
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setUcA003LuKoli($UcA003LuKoli)
    {
      $this->UcA003LuKoli = $UcA003LuKoli;
      return $this;
    }

    /**
     * @return int
     */
    public function getKopuk60Lik()
    {
      return $this->Kopuk60Lik;
    }

    /**
     * @param int $Kopuk60Lik
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setKopuk60Lik($Kopuk60Lik)
    {
      $this->Kopuk60Lik = $Kopuk60Lik;
      return $this;
    }

    /**
     * @return int
     */
    public function getLapTop()
    {
      return $this->LapTop;
    }

    /**
     * @param int $LapTop
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setLapTop($LapTop)
    {
      $this->LapTop = $LapTop;
      return $this;
    }

    /**
     * @return int
     */
    public function getZarf1()
    {
      return $this->Zarf1;
    }

    /**
     * @param int $Zarf1
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setZarf1($Zarf1)
    {
      $this->Zarf1 = $Zarf1;
      return $this;
    }

    /**
     * @return int
     */
    public function getZarf2()
    {
      return $this->Zarf2;
    }

    /**
     * @param int $Zarf2
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setZarf2($Zarf2)
    {
      $this->Zarf2 = $Zarf2;
      return $this;
    }

    /**
     * @return int
     */
    public function getZarf3()
    {
      return $this->Zarf3;
    }

    /**
     * @param int $Zarf3
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setZarf3($Zarf3)
    {
      $this->Zarf3 = $Zarf3;
      return $this;
    }

    /**
     * @return int
     */
    public function getSilindir()
    {
      return $this->Silindir;
    }

    /**
     * @param int $Silindir
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setSilindir($Silindir)
    {
      $this->Silindir = $Silindir;
      return $this;
    }

    /**
     * @return KTahsilatSecenegi
     */
    public function getTEFTahsilatSecenegi()
    {
      return $this->TEFTahsilatSecenegi;
    }

    /**
     * @param KTahsilatSecenegi $TEFTahsilatSecenegi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setTEFTahsilatSecenegi($TEFTahsilatSecenegi)
    {
      $this->TEFTahsilatSecenegi = $TEFTahsilatSecenegi;
      return $this;
    }

    /**
     * @return KargoEvetHayirSeciniz
     */
    public function getYurtDisiSigortaOlsunmu()
    {
      return $this->YurtDisiSigortaOlsunmu;
    }

    /**
     * @param KargoEvetHayirSeciniz $YurtDisiSigortaOlsunmu
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYurtDisiSigortaOlsunmu($YurtDisiSigortaOlsunmu)
    {
      $this->YurtDisiSigortaOlsunmu = $YurtDisiSigortaOlsunmu;
      return $this;
    }

    /**
     * @return KargoEvetHayirSeciniz
     */
    public function getYurtDisiIhracatmi()
    {
      return $this->YurtDisiIhracatmi;
    }

    /**
     * @param KargoEvetHayirSeciniz $YurtDisiIhracatmi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYurtDisiIhracatmi($YurtDisiIhracatmi)
    {
      $this->YurtDisiIhracatmi = $YurtDisiIhracatmi;
      return $this;
    }

    /**
     * @return string
     */
    public function getYurtDisiReferansDegeri()
    {
      return $this->YurtDisiReferansDegeri;
    }

    /**
     * @param string $YurtDisiReferansDegeri
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYurtDisiReferansDegeri($YurtDisiReferansDegeri)
    {
      $this->YurtDisiReferansDegeri = $YurtDisiReferansDegeri;
      return $this;
    }

    /**
     * @return string
     */
    public function getYurtDisiIcerikBilgisi()
    {
      return $this->YurtDisiIcerikBilgisi;
    }

    /**
     * @param string $YurtDisiIcerikBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYurtDisiIcerikBilgisi($YurtDisiIcerikBilgisi)
    {
      $this->YurtDisiIcerikBilgisi = $YurtDisiIcerikBilgisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getYurtDisiKonsimentoCiktisi()
    {
      return $this->YurtDisiKonsimentoCiktisi;
    }

    /**
     * @param string $YurtDisiKonsimentoCiktisi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellumEkBilgi
     */
    public function setYurtDisiKonsimentoCiktisi($YurtDisiKonsimentoCiktisi)
    {
      $this->YurtDisiKonsimentoCiktisi = $YurtDisiKonsimentoCiktisi;
      return $this;
    }

}
