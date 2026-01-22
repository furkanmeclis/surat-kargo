<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariFisi extends Evrak
{

    /**
     * @var DovizliTutar $ToplamBorc
     */
    protected $ToplamBorc = null;

    /**
     * @var DovizliTutar $ToplamAlacak
     */
    protected $ToplamAlacak = null;

    /**
     * @var string $DokumanIzlemeNumarasi
     */
    protected $DokumanIzlemeNumarasi = null;

    /**
     * @var SatisElemaniPointer $Satici
     */
    protected $Satici = null;

    /**
     * @var ArrayOfCariFisiSatiri $Satirlar
     */
    protected $Satirlar = null;

    /**
     * @var int $KaynakEvrakObjId
     */
    protected $KaynakEvrakObjId = null;

    /**
     * @var string $ZKaynakModul
     */
    protected $ZKaynakModul = null;

    /**
     * @var VirmanSebep $VirmanSebep
     */
    protected $VirmanSebep = null;

    /**
     * @var boolean $CreatedFromOdemeTalebi
     */
    protected $CreatedFromOdemeTalebi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $Tarih
     * @param int $KaynakEvrakObjId
     * @param VirmanSebep $VirmanSebep
     * @param boolean $CreatedFromOdemeTalebi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $Tarih, $KaynakEvrakObjId, $VirmanSebep, $CreatedFromOdemeTalebi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tarih);
      $this->KaynakEvrakObjId = $KaynakEvrakObjId;
      $this->VirmanSebep = $VirmanSebep;
      $this->CreatedFromOdemeTalebi = $CreatedFromOdemeTalebi;
    }

    /**
     * @return DovizliTutar
     */
    public function getToplamBorc()
    {
      return $this->ToplamBorc;
    }

    /**
     * @param DovizliTutar $ToplamBorc
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setToplamBorc($ToplamBorc)
    {
      $this->ToplamBorc = $ToplamBorc;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getToplamAlacak()
    {
      return $this->ToplamAlacak;
    }

    /**
     * @param DovizliTutar $ToplamAlacak
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setToplamAlacak($ToplamAlacak)
    {
      $this->ToplamAlacak = $ToplamAlacak;
      return $this;
    }

    /**
     * @return string
     */
    public function getDokumanIzlemeNumarasi()
    {
      return $this->DokumanIzlemeNumarasi;
    }

    /**
     * @param string $DokumanIzlemeNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setDokumanIzlemeNumarasi($DokumanIzlemeNumarasi)
    {
      $this->DokumanIzlemeNumarasi = $DokumanIzlemeNumarasi;
      return $this;
    }

    /**
     * @return SatisElemaniPointer
     */
    public function getSatici()
    {
      return $this->Satici;
    }

    /**
     * @param SatisElemaniPointer $Satici
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setSatici($Satici)
    {
      $this->Satici = $Satici;
      return $this;
    }

    /**
     * @return ArrayOfCariFisiSatiri
     */
    public function getSatirlar()
    {
      return $this->Satirlar;
    }

    /**
     * @param ArrayOfCariFisiSatiri $Satirlar
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setSatirlar($Satirlar)
    {
      $this->Satirlar = $Satirlar;
      return $this;
    }

    /**
     * @return int
     */
    public function getKaynakEvrakObjId()
    {
      return $this->KaynakEvrakObjId;
    }

    /**
     * @param int $KaynakEvrakObjId
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setKaynakEvrakObjId($KaynakEvrakObjId)
    {
      $this->KaynakEvrakObjId = $KaynakEvrakObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getZKaynakModul()
    {
      return $this->ZKaynakModul;
    }

    /**
     * @param string $ZKaynakModul
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setZKaynakModul($ZKaynakModul)
    {
      $this->ZKaynakModul = $ZKaynakModul;
      return $this;
    }

    /**
     * @return VirmanSebep
     */
    public function getVirmanSebep()
    {
      return $this->VirmanSebep;
    }

    /**
     * @param VirmanSebep $VirmanSebep
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setVirmanSebep($VirmanSebep)
    {
      $this->VirmanSebep = $VirmanSebep;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getCreatedFromOdemeTalebi()
    {
      return $this->CreatedFromOdemeTalebi;
    }

    /**
     * @param boolean $CreatedFromOdemeTalebi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisi
     */
    public function setCreatedFromOdemeTalebi($CreatedFromOdemeTalebi)
    {
      $this->CreatedFromOdemeTalebi = $CreatedFromOdemeTalebi;
      return $this;
    }

}
