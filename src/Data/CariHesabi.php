<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariHesabi extends Hesap
{

    /**
     * @var boolean $KaraListede
     */
    protected $KaraListede = null;

    /**
     * @var CariKaraListeTipi $KaraListeTipi
     */
    protected $KaraListeTipi = null;

    /**
     * @var boolean $BlokeDurumda
     */
    protected $BlokeDurumda = null;

    /**
     * @var CariBlokeTipi $BlokeTipi
     */
    protected $BlokeTipi = null;

    /**
     * @var boolean $IlkIslemdeKaraListeyeGirecek
     */
    protected $IlkIslemdeKaraListeyeGirecek = null;

    /**
     * @var boolean $IlkIslemdeBlokeOlacak
     */
    protected $IlkIslemdeBlokeOlacak = null;

    /**
     * @var boolean $SevkBazliHedefGirisi
     */
    protected $SevkBazliHedefGirisi = null;

    /**
     * @var boolean $PaletlilikDurumu
     */
    protected $PaletlilikDurumu = null;

    /**
     * @var boolean $CariKartOnay1
     */
    protected $CariKartOnay1 = null;

    /**
     * @var boolean $CariKartOnay2
     */
    protected $CariKartOnay2 = null;

    /**
     * @var string $Adi2
     */
    protected $Adi2 = null;

    /**
     * @var CariHesapTuru $Turu
     */
    protected $Turu = null;

    /**
     * @var CariHesapTipi $Tip
     */
    protected $Tip = null;

    /**
     * @var CariOzellik $Ozellik1
     */
    protected $Ozellik1 = null;

    /**
     * @var MalzemeSatisFiyatTipleri $MalzemeSatisFiyatTipleri
     */
    protected $MalzemeSatisFiyatTipleri = null;

    /**
     * @var string $VergiDairesi
     */
    protected $VergiDairesi = null;

    /**
     * @var ArrayOfCariHesabiBakiye $Bakiyeler
     */
    protected $Bakiyeler = null;

    /**
     * @var Adres $AdresBilgisi
     */
    protected $AdresBilgisi = null;

    /**
     * @var string $KargoTakipNo
     */
    protected $KargoTakipNo = null;

    /**
     * @var Iletisim $IletisimBilgileri
     */
    protected $IletisimBilgileri = null;

    /**
     * @var string $VergiNo
     */
    protected $VergiNo = null;

    /**
     * @var string $VergiDairesiKodu
     */
    protected $VergiDairesiKodu = null;

    /**
     * @var string $KDVNo
     */
    protected $KDVNo = null;

    /**
     * @var OdemePlaniPointer $OdemePlani
     */
    protected $OdemePlani = null;

    /**
     * @var DovizTuruPointer $IslemDovizi
     */
    protected $IslemDovizi = null;

    /**
     * @var float $RiskLimitiKullanilan
     */
    protected $RiskLimitiKullanilan = null;

    /**
     * @var float $SatisOrani
     */
    protected $SatisOrani = null;

    /**
     * @var RiskKontrolPointer $RiskGrubu
     */
    protected $RiskGrubu = null;

    /**
     * @var \DateTime $MutabakatTarihi
     */
    protected $MutabakatTarihi = null;

    /**
     * @var IsYeriPointer $TakipEdilenIsyeri
     */
    protected $TakipEdilenIsyeri = null;

    /**
     * @var boolean $NegatifOlamaz
     */
    protected $NegatifOlamaz = null;

    /**
     * @var boolean $PozitifOlamaz
     */
    protected $PozitifOlamaz = null;

    /**
     * @var boolean $tevkifatUygulanir
     */
    protected $tevkifatUygulanir = null;

    /**
     * @var YetkiPointer $ReferansYetki
     */
    protected $ReferansYetki = null;

    /**
     * @var BtcButcePazarlamaGrubuPointer $ButcePazarlamaGrubu
     */
    protected $ButcePazarlamaGrubu = null;

    /**
     * @var boolean $DetayButceGir
     */
    protected $DetayButceGir = null;

    /**
     * @var boolean $UstCariMi
     */
    protected $UstCariMi = null;

    /**
     * @var ArrayOfCariBelgesi $Belgeler
     */
    protected $Belgeler = null;

    /**
     * @var int $ForUstCariSorting
     */
    protected $ForUstCariSorting = null;

    /**
     * @var ArrayOfCariHesabiKartBilgisi $KartBilgisiSatirlari
     */
    protected $KartBilgisiSatirlari = null;

    /**
     * @var ArrayOfCariHesabiMusteriKartBilgisi $MusteriKartBilgisiSatirlari
     */
    protected $MusteriKartBilgisiSatirlari = null;

    /**
     * @var boolean $PosYazarKasaCarisi
     */
    protected $PosYazarKasaCarisi = null;

    /**
     * @var SevkiyatTuruPointer $DefaultSevkiyatTuru
     */
    protected $DefaultSevkiyatTuru = null;

    /**
     * @var float $ToplamTeminatTutari
     */
    protected $ToplamTeminatTutari = null;

    /**
     * @var float $ToplamVerilenTeminatTutari
     */
    protected $ToplamVerilenTeminatTutari = null;

    /**
     * @var float $SiparistenDoganRiskTutari
     */
    protected $SiparistenDoganRiskTutari = null;

    /**
     * @var SatisElemaniPointer $B2CSatisPersonel
     */
    protected $B2CSatisPersonel = null;

    /**
     * @var CariZiyaretSikligiPointer $ZiyaretSikligi
     */
    protected $ZiyaretSikligi = null;

    /**
     * @var CariHesabiTipleri $CariHesabiTipNo
     */
    protected $CariHesabiTipNo = null;

    /**
     * @var boolean $ESatisCarisi
     */
    protected $ESatisCarisi = null;

    /**
     * @var ArrayOfCariSevkAdresi $SevkAdresleri
     */
    protected $SevkAdresleri = null;

    /**
     * @var EArsivGonderimTuru $EArsivFaturaTuru
     */
    protected $EArsivFaturaTuru = null;

    /**
     * @var EArsivAdresTuru $EArsivAdresTuru
     */
    protected $EArsivAdresTuru = null;

    /**
     * @var string $EArsivXsltDosyalari
     */
    protected $EArsivXsltDosyalari = null;

    /**
     * @var int $EArsivXsltId
     */
    protected $EArsivXsltId = null;

    /**
     * @var int $MatbuEArsivXsltId
     */
    protected $MatbuEArsivXsltId = null;

    /**
     * @var string $NACEKodu
     */
    protected $NACEKodu = null;

    /**
     * @var boolean $GrupluEArsivFaturasiHazirla
     */
    protected $GrupluEArsivFaturasiHazirla = null;

    /**
     * @var boolean $EArsivSiparisBilgisiEkle
     */
    protected $EArsivSiparisBilgisiEkle = null;

    /**
     * @var boolean $EArsivIrsaliyeBilgisiEkle
     */
    protected $EArsivIrsaliyeBilgisiEkle = null;

    /**
     * @var boolean $EArsivSevkAdresiBilgisiEkle
     */
    protected $EArsivSevkAdresiBilgisiEkle = null;

    /**
     * @var boolean $EArsivEPostaGonderenAktifKullanici
     */
    protected $EArsivEPostaGonderenAktifKullanici = null;

    /**
     * @var string $EArsivEPostaBilgiMailAdresleri
     */
    protected $EArsivEPostaBilgiMailAdresleri = null;

    /**
     * @var string $EArsivEPostaGonderenCustomEMailAdresi
     */
    protected $EArsivEPostaGonderenCustomEMailAdresi = null;

    /**
     * @var CariEntegrasyonTipi $EntegrasyonTipi
     */
    protected $EntegrasyonTipi = null;

    /**
     * @var string $EntegrasyonTipiKodu
     */
    protected $EntegrasyonTipiKodu = null;

    /**
     * @var boolean $EIhracatCarisi
     */
    protected $EIhracatCarisi = null;

    /**
     * @var string $EIhracatResmiUnvani
     */
    protected $EIhracatResmiUnvani = null;

    /**
     * @var string $EIhracatCompanyId
     */
    protected $EIhracatCompanyId = null;

    /**
     * @var EIhracatOdemeBilgisi $EIhracatOdemeBilgisi
     */
    protected $EIhracatOdemeBilgisi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $KaraListede
     * @param CariKaraListeTipi $KaraListeTipi
     * @param boolean $BlokeDurumda
     * @param CariBlokeTipi $BlokeTipi
     * @param boolean $IlkIslemdeKaraListeyeGirecek
     * @param boolean $IlkIslemdeBlokeOlacak
     * @param boolean $SevkBazliHedefGirisi
     * @param boolean $PaletlilikDurumu
     * @param boolean $CariKartOnay1
     * @param boolean $CariKartOnay2
     * @param CariHesapTuru $Turu
     * @param CariHesapTipi $Tip
     * @param CariOzellik $Ozellik1
     * @param MalzemeSatisFiyatTipleri $MalzemeSatisFiyatTipleri
     * @param float $RiskLimitiKullanilan
     * @param float $SatisOrani
     * @param \DateTime $MutabakatTarihi
     * @param boolean $NegatifOlamaz
     * @param boolean $PozitifOlamaz
     * @param boolean $tevkifatUygulanir
     * @param boolean $DetayButceGir
     * @param boolean $UstCariMi
     * @param int $ForUstCariSorting
     * @param boolean $PosYazarKasaCarisi
     * @param float $ToplamTeminatTutari
     * @param float $ToplamVerilenTeminatTutari
     * @param float $SiparistenDoganRiskTutari
     * @param CariHesabiTipleri $CariHesabiTipNo
     * @param boolean $ESatisCarisi
     * @param EArsivGonderimTuru $EArsivFaturaTuru
     * @param EArsivAdresTuru $EArsivAdresTuru
     * @param int $EArsivXsltId
     * @param int $MatbuEArsivXsltId
     * @param boolean $GrupluEArsivFaturasiHazirla
     * @param boolean $EArsivSiparisBilgisiEkle
     * @param boolean $EArsivIrsaliyeBilgisiEkle
     * @param boolean $EArsivSevkAdresiBilgisiEkle
     * @param boolean $EArsivEPostaGonderenAktifKullanici
     * @param CariEntegrasyonTipi $EntegrasyonTipi
     * @param boolean $EIhracatCarisi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KaraListede, $KaraListeTipi, $BlokeDurumda, $BlokeTipi, $IlkIslemdeKaraListeyeGirecek, $IlkIslemdeBlokeOlacak, $SevkBazliHedefGirisi, $PaletlilikDurumu, $CariKartOnay1, $CariKartOnay2, $Turu, $Tip, $Ozellik1, $MalzemeSatisFiyatTipleri, $RiskLimitiKullanilan, $SatisOrani, \DateTime $MutabakatTarihi, $NegatifOlamaz, $PozitifOlamaz, $tevkifatUygulanir, $DetayButceGir, $UstCariMi, $ForUstCariSorting, $PosYazarKasaCarisi, $ToplamTeminatTutari, $ToplamVerilenTeminatTutari, $SiparistenDoganRiskTutari, $CariHesabiTipNo, $ESatisCarisi, $EArsivFaturaTuru, $EArsivAdresTuru, $EArsivXsltId, $MatbuEArsivXsltId, $GrupluEArsivFaturasiHazirla, $EArsivSiparisBilgisiEkle, $EArsivIrsaliyeBilgisiEkle, $EArsivSevkAdresiBilgisiEkle, $EArsivEPostaGonderenAktifKullanici, $EntegrasyonTipi, $EIhracatCarisi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->KaraListede = $KaraListede;
      $this->KaraListeTipi = $KaraListeTipi;
      $this->BlokeDurumda = $BlokeDurumda;
      $this->BlokeTipi = $BlokeTipi;
      $this->IlkIslemdeKaraListeyeGirecek = $IlkIslemdeKaraListeyeGirecek;
      $this->IlkIslemdeBlokeOlacak = $IlkIslemdeBlokeOlacak;
      $this->SevkBazliHedefGirisi = $SevkBazliHedefGirisi;
      $this->PaletlilikDurumu = $PaletlilikDurumu;
      $this->CariKartOnay1 = $CariKartOnay1;
      $this->CariKartOnay2 = $CariKartOnay2;
      $this->Turu = $Turu;
      $this->Tip = $Tip;
      $this->Ozellik1 = $Ozellik1;
      $this->MalzemeSatisFiyatTipleri = $MalzemeSatisFiyatTipleri;
      $this->RiskLimitiKullanilan = $RiskLimitiKullanilan;
      $this->SatisOrani = $SatisOrani;
      $this->MutabakatTarihi = $MutabakatTarihi->format(\DateTime::ATOM);
      $this->NegatifOlamaz = $NegatifOlamaz;
      $this->PozitifOlamaz = $PozitifOlamaz;
      $this->tevkifatUygulanir = $tevkifatUygulanir;
      $this->DetayButceGir = $DetayButceGir;
      $this->UstCariMi = $UstCariMi;
      $this->ForUstCariSorting = $ForUstCariSorting;
      $this->PosYazarKasaCarisi = $PosYazarKasaCarisi;
      $this->ToplamTeminatTutari = $ToplamTeminatTutari;
      $this->ToplamVerilenTeminatTutari = $ToplamVerilenTeminatTutari;
      $this->SiparistenDoganRiskTutari = $SiparistenDoganRiskTutari;
      $this->CariHesabiTipNo = $CariHesabiTipNo;
      $this->ESatisCarisi = $ESatisCarisi;
      $this->EArsivFaturaTuru = $EArsivFaturaTuru;
      $this->EArsivAdresTuru = $EArsivAdresTuru;
      $this->EArsivXsltId = $EArsivXsltId;
      $this->MatbuEArsivXsltId = $MatbuEArsivXsltId;
      $this->GrupluEArsivFaturasiHazirla = $GrupluEArsivFaturasiHazirla;
      $this->EArsivSiparisBilgisiEkle = $EArsivSiparisBilgisiEkle;
      $this->EArsivIrsaliyeBilgisiEkle = $EArsivIrsaliyeBilgisiEkle;
      $this->EArsivSevkAdresiBilgisiEkle = $EArsivSevkAdresiBilgisiEkle;
      $this->EArsivEPostaGonderenAktifKullanici = $EArsivEPostaGonderenAktifKullanici;
      $this->EntegrasyonTipi = $EntegrasyonTipi;
      $this->EIhracatCarisi = $EIhracatCarisi;
    }

    /**
     * @return boolean
     */
    public function getKaraListede()
    {
      return $this->KaraListede;
    }

    /**
     * @param boolean $KaraListede
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setKaraListede($KaraListede)
    {
      $this->KaraListede = $KaraListede;
      return $this;
    }

    /**
     * @return CariKaraListeTipi
     */
    public function getKaraListeTipi()
    {
      return $this->KaraListeTipi;
    }

    /**
     * @param CariKaraListeTipi $KaraListeTipi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setKaraListeTipi($KaraListeTipi)
    {
      $this->KaraListeTipi = $KaraListeTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getBlokeDurumda()
    {
      return $this->BlokeDurumda;
    }

    /**
     * @param boolean $BlokeDurumda
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setBlokeDurumda($BlokeDurumda)
    {
      $this->BlokeDurumda = $BlokeDurumda;
      return $this;
    }

    /**
     * @return CariBlokeTipi
     */
    public function getBlokeTipi()
    {
      return $this->BlokeTipi;
    }

    /**
     * @param CariBlokeTipi $BlokeTipi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setBlokeTipi($BlokeTipi)
    {
      $this->BlokeTipi = $BlokeTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIlkIslemdeKaraListeyeGirecek()
    {
      return $this->IlkIslemdeKaraListeyeGirecek;
    }

    /**
     * @param boolean $IlkIslemdeKaraListeyeGirecek
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setIlkIslemdeKaraListeyeGirecek($IlkIslemdeKaraListeyeGirecek)
    {
      $this->IlkIslemdeKaraListeyeGirecek = $IlkIslemdeKaraListeyeGirecek;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIlkIslemdeBlokeOlacak()
    {
      return $this->IlkIslemdeBlokeOlacak;
    }

    /**
     * @param boolean $IlkIslemdeBlokeOlacak
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setIlkIslemdeBlokeOlacak($IlkIslemdeBlokeOlacak)
    {
      $this->IlkIslemdeBlokeOlacak = $IlkIslemdeBlokeOlacak;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSevkBazliHedefGirisi()
    {
      return $this->SevkBazliHedefGirisi;
    }

    /**
     * @param boolean $SevkBazliHedefGirisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setSevkBazliHedefGirisi($SevkBazliHedefGirisi)
    {
      $this->SevkBazliHedefGirisi = $SevkBazliHedefGirisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getPaletlilikDurumu()
    {
      return $this->PaletlilikDurumu;
    }

    /**
     * @param boolean $PaletlilikDurumu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setPaletlilikDurumu($PaletlilikDurumu)
    {
      $this->PaletlilikDurumu = $PaletlilikDurumu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getCariKartOnay1()
    {
      return $this->CariKartOnay1;
    }

    /**
     * @param boolean $CariKartOnay1
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setCariKartOnay1($CariKartOnay1)
    {
      $this->CariKartOnay1 = $CariKartOnay1;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getCariKartOnay2()
    {
      return $this->CariKartOnay2;
    }

    /**
     * @param boolean $CariKartOnay2
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setCariKartOnay2($CariKartOnay2)
    {
      $this->CariKartOnay2 = $CariKartOnay2;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdi2()
    {
      return $this->Adi2;
    }

    /**
     * @param string $Adi2
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setAdi2($Adi2)
    {
      $this->Adi2 = $Adi2;
      return $this;
    }

    /**
     * @return CariHesapTuru
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param CariHesapTuru $Turu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return CariHesapTipi
     */
    public function getTip()
    {
      return $this->Tip;
    }

    /**
     * @param CariHesapTipi $Tip
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setTip($Tip)
    {
      $this->Tip = $Tip;
      return $this;
    }

    /**
     * @return CariOzellik
     */
    public function getOzellik1()
    {
      return $this->Ozellik1;
    }

    /**
     * @param CariOzellik $Ozellik1
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setOzellik1($Ozellik1)
    {
      $this->Ozellik1 = $Ozellik1;
      return $this;
    }

    /**
     * @return MalzemeSatisFiyatTipleri
     */
    public function getMalzemeSatisFiyatTipleri()
    {
      return $this->MalzemeSatisFiyatTipleri;
    }

    /**
     * @param MalzemeSatisFiyatTipleri $MalzemeSatisFiyatTipleri
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setMalzemeSatisFiyatTipleri($MalzemeSatisFiyatTipleri)
    {
      $this->MalzemeSatisFiyatTipleri = $MalzemeSatisFiyatTipleri;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setVergiDairesi($VergiDairesi)
    {
      $this->VergiDairesi = $VergiDairesi;
      return $this;
    }

    /**
     * @return ArrayOfCariHesabiBakiye
     */
    public function getBakiyeler()
    {
      return $this->Bakiyeler;
    }

    /**
     * @param ArrayOfCariHesabiBakiye $Bakiyeler
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setBakiyeler($Bakiyeler)
    {
      $this->Bakiyeler = $Bakiyeler;
      return $this;
    }

    /**
     * @return Adres
     */
    public function getAdresBilgisi()
    {
      return $this->AdresBilgisi;
    }

    /**
     * @param Adres $AdresBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setAdresBilgisi($AdresBilgisi)
    {
      $this->AdresBilgisi = $AdresBilgisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoTakipNo()
    {
      return $this->KargoTakipNo;
    }

    /**
     * @param string $KargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setKargoTakipNo($KargoTakipNo)
    {
      $this->KargoTakipNo = $KargoTakipNo;
      return $this;
    }

    /**
     * @return Iletisim
     */
    public function getIletisimBilgileri()
    {
      return $this->IletisimBilgileri;
    }

    /**
     * @param Iletisim $IletisimBilgileri
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setIletisimBilgileri($IletisimBilgileri)
    {
      $this->IletisimBilgileri = $IletisimBilgileri;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setVergiNo($VergiNo)
    {
      $this->VergiNo = $VergiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiDairesiKodu()
    {
      return $this->VergiDairesiKodu;
    }

    /**
     * @param string $VergiDairesiKodu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setVergiDairesiKodu($VergiDairesiKodu)
    {
      $this->VergiDairesiKodu = $VergiDairesiKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKDVNo()
    {
      return $this->KDVNo;
    }

    /**
     * @param string $KDVNo
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setKDVNo($KDVNo)
    {
      $this->KDVNo = $KDVNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setOdemePlani($OdemePlani)
    {
      $this->OdemePlani = $OdemePlani;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getIslemDovizi()
    {
      return $this->IslemDovizi;
    }

    /**
     * @param DovizTuruPointer $IslemDovizi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setIslemDovizi($IslemDovizi)
    {
      $this->IslemDovizi = $IslemDovizi;
      return $this;
    }

    /**
     * @return float
     */
    public function getRiskLimitiKullanilan()
    {
      return $this->RiskLimitiKullanilan;
    }

    /**
     * @param float $RiskLimitiKullanilan
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setRiskLimitiKullanilan($RiskLimitiKullanilan)
    {
      $this->RiskLimitiKullanilan = $RiskLimitiKullanilan;
      return $this;
    }

    /**
     * @return float
     */
    public function getSatisOrani()
    {
      return $this->SatisOrani;
    }

    /**
     * @param float $SatisOrani
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setSatisOrani($SatisOrani)
    {
      $this->SatisOrani = $SatisOrani;
      return $this;
    }

    /**
     * @return RiskKontrolPointer
     */
    public function getRiskGrubu()
    {
      return $this->RiskGrubu;
    }

    /**
     * @param RiskKontrolPointer $RiskGrubu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setRiskGrubu($RiskGrubu)
    {
      $this->RiskGrubu = $RiskGrubu;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getMutabakatTarihi()
    {
      if ($this->MutabakatTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->MutabakatTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $MutabakatTarihi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setMutabakatTarihi(\DateTime $MutabakatTarihi)
    {
      $this->MutabakatTarihi = $MutabakatTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getTakipEdilenIsyeri()
    {
      return $this->TakipEdilenIsyeri;
    }

    /**
     * @param IsYeriPointer $TakipEdilenIsyeri
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setTakipEdilenIsyeri($TakipEdilenIsyeri)
    {
      $this->TakipEdilenIsyeri = $TakipEdilenIsyeri;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getNegatifOlamaz()
    {
      return $this->NegatifOlamaz;
    }

    /**
     * @param boolean $NegatifOlamaz
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setNegatifOlamaz($NegatifOlamaz)
    {
      $this->NegatifOlamaz = $NegatifOlamaz;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getPozitifOlamaz()
    {
      return $this->PozitifOlamaz;
    }

    /**
     * @param boolean $PozitifOlamaz
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setPozitifOlamaz($PozitifOlamaz)
    {
      $this->PozitifOlamaz = $PozitifOlamaz;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTevkifatUygulanir()
    {
      return $this->tevkifatUygulanir;
    }

    /**
     * @param boolean $tevkifatUygulanir
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setTevkifatUygulanir($tevkifatUygulanir)
    {
      $this->tevkifatUygulanir = $tevkifatUygulanir;
      return $this;
    }

    /**
     * @return YetkiPointer
     */
    public function getReferansYetki()
    {
      return $this->ReferansYetki;
    }

    /**
     * @param YetkiPointer $ReferansYetki
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setReferansYetki($ReferansYetki)
    {
      $this->ReferansYetki = $ReferansYetki;
      return $this;
    }

    /**
     * @return BtcButcePazarlamaGrubuPointer
     */
    public function getButcePazarlamaGrubu()
    {
      return $this->ButcePazarlamaGrubu;
    }

    /**
     * @param BtcButcePazarlamaGrubuPointer $ButcePazarlamaGrubu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setButcePazarlamaGrubu($ButcePazarlamaGrubu)
    {
      $this->ButcePazarlamaGrubu = $ButcePazarlamaGrubu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getDetayButceGir()
    {
      return $this->DetayButceGir;
    }

    /**
     * @param boolean $DetayButceGir
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setDetayButceGir($DetayButceGir)
    {
      $this->DetayButceGir = $DetayButceGir;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getUstCariMi()
    {
      return $this->UstCariMi;
    }

    /**
     * @param boolean $UstCariMi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setUstCariMi($UstCariMi)
    {
      $this->UstCariMi = $UstCariMi;
      return $this;
    }

    /**
     * @return ArrayOfCariBelgesi
     */
    public function getBelgeler()
    {
      return $this->Belgeler;
    }

    /**
     * @param ArrayOfCariBelgesi $Belgeler
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setBelgeler($Belgeler)
    {
      $this->Belgeler = $Belgeler;
      return $this;
    }

    /**
     * @return int
     */
    public function getForUstCariSorting()
    {
      return $this->ForUstCariSorting;
    }

    /**
     * @param int $ForUstCariSorting
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setForUstCariSorting($ForUstCariSorting)
    {
      $this->ForUstCariSorting = $ForUstCariSorting;
      return $this;
    }

    /**
     * @return ArrayOfCariHesabiKartBilgisi
     */
    public function getKartBilgisiSatirlari()
    {
      return $this->KartBilgisiSatirlari;
    }

    /**
     * @param ArrayOfCariHesabiKartBilgisi $KartBilgisiSatirlari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setKartBilgisiSatirlari($KartBilgisiSatirlari)
    {
      $this->KartBilgisiSatirlari = $KartBilgisiSatirlari;
      return $this;
    }

    /**
     * @return ArrayOfCariHesabiMusteriKartBilgisi
     */
    public function getMusteriKartBilgisiSatirlari()
    {
      return $this->MusteriKartBilgisiSatirlari;
    }

    /**
     * @param ArrayOfCariHesabiMusteriKartBilgisi $MusteriKartBilgisiSatirlari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setMusteriKartBilgisiSatirlari($MusteriKartBilgisiSatirlari)
    {
      $this->MusteriKartBilgisiSatirlari = $MusteriKartBilgisiSatirlari;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getPosYazarKasaCarisi()
    {
      return $this->PosYazarKasaCarisi;
    }

    /**
     * @param boolean $PosYazarKasaCarisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setPosYazarKasaCarisi($PosYazarKasaCarisi)
    {
      $this->PosYazarKasaCarisi = $PosYazarKasaCarisi;
      return $this;
    }

    /**
     * @return SevkiyatTuruPointer
     */
    public function getDefaultSevkiyatTuru()
    {
      return $this->DefaultSevkiyatTuru;
    }

    /**
     * @param SevkiyatTuruPointer $DefaultSevkiyatTuru
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setDefaultSevkiyatTuru($DefaultSevkiyatTuru)
    {
      $this->DefaultSevkiyatTuru = $DefaultSevkiyatTuru;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamTeminatTutari()
    {
      return $this->ToplamTeminatTutari;
    }

    /**
     * @param float $ToplamTeminatTutari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setToplamTeminatTutari($ToplamTeminatTutari)
    {
      $this->ToplamTeminatTutari = $ToplamTeminatTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamVerilenTeminatTutari()
    {
      return $this->ToplamVerilenTeminatTutari;
    }

    /**
     * @param float $ToplamVerilenTeminatTutari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setToplamVerilenTeminatTutari($ToplamVerilenTeminatTutari)
    {
      $this->ToplamVerilenTeminatTutari = $ToplamVerilenTeminatTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getSiparistenDoganRiskTutari()
    {
      return $this->SiparistenDoganRiskTutari;
    }

    /**
     * @param float $SiparistenDoganRiskTutari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setSiparistenDoganRiskTutari($SiparistenDoganRiskTutari)
    {
      $this->SiparistenDoganRiskTutari = $SiparistenDoganRiskTutari;
      return $this;
    }

    /**
     * @return SatisElemaniPointer
     */
    public function getB2CSatisPersonel()
    {
      return $this->B2CSatisPersonel;
    }

    /**
     * @param SatisElemaniPointer $B2CSatisPersonel
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setB2CSatisPersonel($B2CSatisPersonel)
    {
      $this->B2CSatisPersonel = $B2CSatisPersonel;
      return $this;
    }

    /**
     * @return CariZiyaretSikligiPointer
     */
    public function getZiyaretSikligi()
    {
      return $this->ZiyaretSikligi;
    }

    /**
     * @param CariZiyaretSikligiPointer $ZiyaretSikligi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setZiyaretSikligi($ZiyaretSikligi)
    {
      $this->ZiyaretSikligi = $ZiyaretSikligi;
      return $this;
    }

    /**
     * @return CariHesabiTipleri
     */
    public function getCariHesabiTipNo()
    {
      return $this->CariHesabiTipNo;
    }

    /**
     * @param CariHesabiTipleri $CariHesabiTipNo
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setCariHesabiTipNo($CariHesabiTipNo)
    {
      $this->CariHesabiTipNo = $CariHesabiTipNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getESatisCarisi()
    {
      return $this->ESatisCarisi;
    }

    /**
     * @param boolean $ESatisCarisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setESatisCarisi($ESatisCarisi)
    {
      $this->ESatisCarisi = $ESatisCarisi;
      return $this;
    }

    /**
     * @return ArrayOfCariSevkAdresi
     */
    public function getSevkAdresleri()
    {
      return $this->SevkAdresleri;
    }

    /**
     * @param ArrayOfCariSevkAdresi $SevkAdresleri
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setSevkAdresleri($SevkAdresleri)
    {
      $this->SevkAdresleri = $SevkAdresleri;
      return $this;
    }

    /**
     * @return EArsivGonderimTuru
     */
    public function getEArsivFaturaTuru()
    {
      return $this->EArsivFaturaTuru;
    }

    /**
     * @param EArsivGonderimTuru $EArsivFaturaTuru
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivFaturaTuru($EArsivFaturaTuru)
    {
      $this->EArsivFaturaTuru = $EArsivFaturaTuru;
      return $this;
    }

    /**
     * @return EArsivAdresTuru
     */
    public function getEArsivAdresTuru()
    {
      return $this->EArsivAdresTuru;
    }

    /**
     * @param EArsivAdresTuru $EArsivAdresTuru
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivAdresTuru($EArsivAdresTuru)
    {
      $this->EArsivAdresTuru = $EArsivAdresTuru;
      return $this;
    }

    /**
     * @return string
     */
    public function getEArsivXsltDosyalari()
    {
      return $this->EArsivXsltDosyalari;
    }

    /**
     * @param string $EArsivXsltDosyalari
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivXsltDosyalari($EArsivXsltDosyalari)
    {
      $this->EArsivXsltDosyalari = $EArsivXsltDosyalari;
      return $this;
    }

    /**
     * @return int
     */
    public function getEArsivXsltId()
    {
      return $this->EArsivXsltId;
    }

    /**
     * @param int $EArsivXsltId
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivXsltId($EArsivXsltId)
    {
      $this->EArsivXsltId = $EArsivXsltId;
      return $this;
    }

    /**
     * @return int
     */
    public function getMatbuEArsivXsltId()
    {
      return $this->MatbuEArsivXsltId;
    }

    /**
     * @param int $MatbuEArsivXsltId
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setMatbuEArsivXsltId($MatbuEArsivXsltId)
    {
      $this->MatbuEArsivXsltId = $MatbuEArsivXsltId;
      return $this;
    }

    /**
     * @return string
     */
    public function getNACEKodu()
    {
      return $this->NACEKodu;
    }

    /**
     * @param string $NACEKodu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setNACEKodu($NACEKodu)
    {
      $this->NACEKodu = $NACEKodu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGrupluEArsivFaturasiHazirla()
    {
      return $this->GrupluEArsivFaturasiHazirla;
    }

    /**
     * @param boolean $GrupluEArsivFaturasiHazirla
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setGrupluEArsivFaturasiHazirla($GrupluEArsivFaturasiHazirla)
    {
      $this->GrupluEArsivFaturasiHazirla = $GrupluEArsivFaturasiHazirla;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEArsivSiparisBilgisiEkle()
    {
      return $this->EArsivSiparisBilgisiEkle;
    }

    /**
     * @param boolean $EArsivSiparisBilgisiEkle
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivSiparisBilgisiEkle($EArsivSiparisBilgisiEkle)
    {
      $this->EArsivSiparisBilgisiEkle = $EArsivSiparisBilgisiEkle;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEArsivIrsaliyeBilgisiEkle()
    {
      return $this->EArsivIrsaliyeBilgisiEkle;
    }

    /**
     * @param boolean $EArsivIrsaliyeBilgisiEkle
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivIrsaliyeBilgisiEkle($EArsivIrsaliyeBilgisiEkle)
    {
      $this->EArsivIrsaliyeBilgisiEkle = $EArsivIrsaliyeBilgisiEkle;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEArsivSevkAdresiBilgisiEkle()
    {
      return $this->EArsivSevkAdresiBilgisiEkle;
    }

    /**
     * @param boolean $EArsivSevkAdresiBilgisiEkle
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivSevkAdresiBilgisiEkle($EArsivSevkAdresiBilgisiEkle)
    {
      $this->EArsivSevkAdresiBilgisiEkle = $EArsivSevkAdresiBilgisiEkle;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEArsivEPostaGonderenAktifKullanici()
    {
      return $this->EArsivEPostaGonderenAktifKullanici;
    }

    /**
     * @param boolean $EArsivEPostaGonderenAktifKullanici
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivEPostaGonderenAktifKullanici($EArsivEPostaGonderenAktifKullanici)
    {
      $this->EArsivEPostaGonderenAktifKullanici = $EArsivEPostaGonderenAktifKullanici;
      return $this;
    }

    /**
     * @return string
     */
    public function getEArsivEPostaBilgiMailAdresleri()
    {
      return $this->EArsivEPostaBilgiMailAdresleri;
    }

    /**
     * @param string $EArsivEPostaBilgiMailAdresleri
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivEPostaBilgiMailAdresleri($EArsivEPostaBilgiMailAdresleri)
    {
      $this->EArsivEPostaBilgiMailAdresleri = $EArsivEPostaBilgiMailAdresleri;
      return $this;
    }

    /**
     * @return string
     */
    public function getEArsivEPostaGonderenCustomEMailAdresi()
    {
      return $this->EArsivEPostaGonderenCustomEMailAdresi;
    }

    /**
     * @param string $EArsivEPostaGonderenCustomEMailAdresi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEArsivEPostaGonderenCustomEMailAdresi($EArsivEPostaGonderenCustomEMailAdresi)
    {
      $this->EArsivEPostaGonderenCustomEMailAdresi = $EArsivEPostaGonderenCustomEMailAdresi;
      return $this;
    }

    /**
     * @return CariEntegrasyonTipi
     */
    public function getEntegrasyonTipi()
    {
      return $this->EntegrasyonTipi;
    }

    /**
     * @param CariEntegrasyonTipi $EntegrasyonTipi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEntegrasyonTipi($EntegrasyonTipi)
    {
      $this->EntegrasyonTipi = $EntegrasyonTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonTipiKodu()
    {
      return $this->EntegrasyonTipiKodu;
    }

    /**
     * @param string $EntegrasyonTipiKodu
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEntegrasyonTipiKodu($EntegrasyonTipiKodu)
    {
      $this->EntegrasyonTipiKodu = $EntegrasyonTipiKodu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEIhracatCarisi()
    {
      return $this->EIhracatCarisi;
    }

    /**
     * @param boolean $EIhracatCarisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEIhracatCarisi($EIhracatCarisi)
    {
      $this->EIhracatCarisi = $EIhracatCarisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEIhracatResmiUnvani()
    {
      return $this->EIhracatResmiUnvani;
    }

    /**
     * @param string $EIhracatResmiUnvani
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEIhracatResmiUnvani($EIhracatResmiUnvani)
    {
      $this->EIhracatResmiUnvani = $EIhracatResmiUnvani;
      return $this;
    }

    /**
     * @return string
     */
    public function getEIhracatCompanyId()
    {
      return $this->EIhracatCompanyId;
    }

    /**
     * @param string $EIhracatCompanyId
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEIhracatCompanyId($EIhracatCompanyId)
    {
      $this->EIhracatCompanyId = $EIhracatCompanyId;
      return $this;
    }

    /**
     * @return EIhracatOdemeBilgisi
     */
    public function getEIhracatOdemeBilgisi()
    {
      return $this->EIhracatOdemeBilgisi;
    }

    /**
     * @param EIhracatOdemeBilgisi $EIhracatOdemeBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabi
     */
    public function setEIhracatOdemeBilgisi($EIhracatOdemeBilgisi)
    {
      $this->EIhracatOdemeBilgisi = $EIhracatOdemeBilgisi;
      return $this;
    }

}
