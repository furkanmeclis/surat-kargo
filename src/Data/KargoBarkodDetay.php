<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkodDetay
{

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $OzelKargoTakipNo
     */
    protected $OzelKargoTakipNo = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var string $AliciCariUnvan
     */
    protected $AliciCariUnvan = null;

    /**
     * @var string $AliciCariKodu
     */
    protected $AliciCariKodu = null;

    /**
     * @var string $AliciCariAdres
     */
    protected $AliciCariAdres = null;

    /**
     * @var string $AliciCariTel
     */
    protected $AliciCariTel = null;

    /**
     * @var string $AliciSube
     */
    protected $AliciSube = null;

    /**
     * @var string $GonderenCariUnvan
     */
    protected $GonderenCariUnvan = null;

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $GonderenCariAdres
     */
    protected $GonderenCariAdres = null;

    /**
     * @var string $GonderenSube
     */
    protected $GonderenSube = null;

    /**
     * @var string $GonderenCariTel
     */
    protected $GonderenCariTel = null;

    /**
     * @var string $GonderenSubeTel
     */
    protected $GonderenSubeTel = null;

    /**
     * @var string $VarisSube
     */
    protected $VarisSube = null;

    /**
     * @var string $IlkAktarma
     */
    protected $IlkAktarma = null;

    /**
     * @var string $SonAktarma
     */
    protected $SonAktarma = null;

    /**
     * @var string $ToplamDesi
     */
    protected $ToplamDesi = null;

    /**
     * @var string $ToplamKg
     */
    protected $ToplamKg = null;

    /**
     * @var string $ParcaAdedi
     */
    protected $ParcaAdedi = null;

    /**
     * @var string $ParcaSiraSayi
     */
    protected $ParcaSiraSayi = null;

    /**
     * @var string $SeriSiraNo
     */
    protected $SeriSiraNo = null;

    /**
     * @var string $EvrakSaat
     */
    protected $EvrakSaat = null;

    /**
     * @var string $IlIlce
     */
    protected $IlIlce = null;

    /**
     * @var string $TeslimSekli
     */
    protected $TeslimSekli = null;

    /**
     * @var string $AliciAciklama2
     */
    protected $AliciAciklama2 = null;

    /**
     * @var string $AliciAciklama1
     */
    protected $AliciAciklama1 = null;

    /**
     * @var string $AliciAciklama
     */
    protected $AliciAciklama = null;

    /**
     * @var string $Birim
     */
    protected $Birim = null;

    /**
     * @var string $IcerikBilgisi
     */
    protected $IcerikBilgisi = null;

    /**
     * @var string $KapidaOdemeTutari
     */
    protected $KapidaOdemeTutari = null;

    /**
     * @var string $AktarmaSubeKodu
     */
    protected $AktarmaSubeKodu = null;

    /**
     * @var string $KonsolidasyonNo
     */
    protected $KonsolidasyonNo = null;

    /**
     * @var string $KuryeCalismaAlani
     */
    protected $KuryeCalismaAlani = null;

    /**
     * @var KWebKargoOdemeTipi $OdemeTipi
     */
    protected $OdemeTipi = null;

    /**
     * @param KWebKargoOdemeTipi $OdemeTipi
     */
    public function __construct($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return string
     */
    public function getOzelKargoTakipNo()
    {
      return $this->OzelKargoTakipNo;
    }

    /**
     * @param string $OzelKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setOzelKargoTakipNo($OzelKargoTakipNo)
    {
      $this->OzelKargoTakipNo = $OzelKargoTakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariUnvan()
    {
      return $this->AliciCariUnvan;
    }

    /**
     * @param string $AliciCariUnvan
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciCariUnvan($AliciCariUnvan)
    {
      $this->AliciCariUnvan = $AliciCariUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariKodu()
    {
      return $this->AliciCariKodu;
    }

    /**
     * @param string $AliciCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciCariKodu($AliciCariKodu)
    {
      $this->AliciCariKodu = $AliciCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariAdres()
    {
      return $this->AliciCariAdres;
    }

    /**
     * @param string $AliciCariAdres
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciCariAdres($AliciCariAdres)
    {
      $this->AliciCariAdres = $AliciCariAdres;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariTel()
    {
      return $this->AliciCariTel;
    }

    /**
     * @param string $AliciCariTel
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciCariTel($AliciCariTel)
    {
      $this->AliciCariTel = $AliciCariTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciSube()
    {
      return $this->AliciSube;
    }

    /**
     * @param string $AliciSube
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciSube($AliciSube)
    {
      $this->AliciSube = $AliciSube;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenCariUnvan()
    {
      return $this->GonderenCariUnvan;
    }

    /**
     * @param string $GonderenCariUnvan
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenCariUnvan($GonderenCariUnvan)
    {
      $this->GonderenCariUnvan = $GonderenCariUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenCariKodu()
    {
      return $this->GonderenCariKodu;
    }

    /**
     * @param string $GonderenCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenCariAdres()
    {
      return $this->GonderenCariAdres;
    }

    /**
     * @param string $GonderenCariAdres
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenCariAdres($GonderenCariAdres)
    {
      $this->GonderenCariAdres = $GonderenCariAdres;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenSube()
    {
      return $this->GonderenSube;
    }

    /**
     * @param string $GonderenSube
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenSube($GonderenSube)
    {
      $this->GonderenSube = $GonderenSube;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenCariTel()
    {
      return $this->GonderenCariTel;
    }

    /**
     * @param string $GonderenCariTel
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenCariTel($GonderenCariTel)
    {
      $this->GonderenCariTel = $GonderenCariTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenSubeTel()
    {
      return $this->GonderenSubeTel;
    }

    /**
     * @param string $GonderenSubeTel
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setGonderenSubeTel($GonderenSubeTel)
    {
      $this->GonderenSubeTel = $GonderenSubeTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getVarisSube()
    {
      return $this->VarisSube;
    }

    /**
     * @param string $VarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setVarisSube($VarisSube)
    {
      $this->VarisSube = $VarisSube;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlkAktarma()
    {
      return $this->IlkAktarma;
    }

    /**
     * @param string $IlkAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setIlkAktarma($IlkAktarma)
    {
      $this->IlkAktarma = $IlkAktarma;
      return $this;
    }

    /**
     * @return string
     */
    public function getSonAktarma()
    {
      return $this->SonAktarma;
    }

    /**
     * @param string $SonAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setSonAktarma($SonAktarma)
    {
      $this->SonAktarma = $SonAktarma;
      return $this;
    }

    /**
     * @return string
     */
    public function getToplamDesi()
    {
      return $this->ToplamDesi;
    }

    /**
     * @param string $ToplamDesi
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setToplamDesi($ToplamDesi)
    {
      $this->ToplamDesi = $ToplamDesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getToplamKg()
    {
      return $this->ToplamKg;
    }

    /**
     * @param string $ToplamKg
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setToplamKg($ToplamKg)
    {
      $this->ToplamKg = $ToplamKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getParcaAdedi()
    {
      return $this->ParcaAdedi;
    }

    /**
     * @param string $ParcaAdedi
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setParcaAdedi($ParcaAdedi)
    {
      $this->ParcaAdedi = $ParcaAdedi;
      return $this;
    }

    /**
     * @return string
     */
    public function getParcaSiraSayi()
    {
      return $this->ParcaSiraSayi;
    }

    /**
     * @param string $ParcaSiraSayi
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setParcaSiraSayi($ParcaSiraSayi)
    {
      $this->ParcaSiraSayi = $ParcaSiraSayi;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeriSiraNo()
    {
      return $this->SeriSiraNo;
    }

    /**
     * @param string $SeriSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setSeriSiraNo($SeriSiraNo)
    {
      $this->SeriSiraNo = $SeriSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakSaat()
    {
      return $this->EvrakSaat;
    }

    /**
     * @param string $EvrakSaat
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setEvrakSaat($EvrakSaat)
    {
      $this->EvrakSaat = $EvrakSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlIlce()
    {
      return $this->IlIlce;
    }

    /**
     * @param string $IlIlce
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setIlIlce($IlIlce)
    {
      $this->IlIlce = $IlIlce;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimSekli()
    {
      return $this->TeslimSekli;
    }

    /**
     * @param string $TeslimSekli
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setTeslimSekli($TeslimSekli)
    {
      $this->TeslimSekli = $TeslimSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAciklama2()
    {
      return $this->AliciAciklama2;
    }

    /**
     * @param string $AliciAciklama2
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciAciklama2($AliciAciklama2)
    {
      $this->AliciAciklama2 = $AliciAciklama2;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAciklama1()
    {
      return $this->AliciAciklama1;
    }

    /**
     * @param string $AliciAciklama1
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciAciklama1($AliciAciklama1)
    {
      $this->AliciAciklama1 = $AliciAciklama1;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAciklama()
    {
      return $this->AliciAciklama;
    }

    /**
     * @param string $AliciAciklama
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAliciAciklama($AliciAciklama)
    {
      $this->AliciAciklama = $AliciAciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getBirim()
    {
      return $this->Birim;
    }

    /**
     * @param string $Birim
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setBirim($Birim)
    {
      $this->Birim = $Birim;
      return $this;
    }

    /**
     * @return string
     */
    public function getIcerikBilgisi()
    {
      return $this->IcerikBilgisi;
    }

    /**
     * @param string $IcerikBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setIcerikBilgisi($IcerikBilgisi)
    {
      $this->IcerikBilgisi = $IcerikBilgisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKapidaOdemeTutari()
    {
      return $this->KapidaOdemeTutari;
    }

    /**
     * @param string $KapidaOdemeTutari
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setKapidaOdemeTutari($KapidaOdemeTutari)
    {
      $this->KapidaOdemeTutari = $KapidaOdemeTutari;
      return $this;
    }

    /**
     * @return string
     */
    public function getAktarmaSubeKodu()
    {
      return $this->AktarmaSubeKodu;
    }

    /**
     * @param string $AktarmaSubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setAktarmaSubeKodu($AktarmaSubeKodu)
    {
      $this->AktarmaSubeKodu = $AktarmaSubeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKonsolidasyonNo()
    {
      return $this->KonsolidasyonNo;
    }

    /**
     * @param string $KonsolidasyonNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setKonsolidasyonNo($KonsolidasyonNo)
    {
      $this->KonsolidasyonNo = $KonsolidasyonNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getKuryeCalismaAlani()
    {
      return $this->KuryeCalismaAlani;
    }

    /**
     * @param string $KuryeCalismaAlani
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setKuryeCalismaAlani($KuryeCalismaAlani)
    {
      $this->KuryeCalismaAlani = $KuryeCalismaAlani;
      return $this;
    }

    /**
     * @return KWebKargoOdemeTipi
     */
    public function getOdemeTipi()
    {
      return $this->OdemeTipi;
    }

    /**
     * @param KWebKargoOdemeTipi $OdemeTipi
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodDetay
     */
    public function setOdemeTipi($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
      return $this;
    }

}
