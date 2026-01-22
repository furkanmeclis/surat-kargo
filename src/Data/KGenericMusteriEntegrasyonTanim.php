<?php

namespace FurkanMeclis\SuratKargo\Data;

class KGenericMusteriEntegrasyonTanim extends Entity
{

    /**
     * @var string $EntegrasyonAdi
     */
    protected $EntegrasyonAdi = null;

    /**
     * @var string $WebServisWsdlAdresi
     */
    protected $WebServisWsdlAdresi = null;

    /**
     * @var string $BilgiCekmeKodu
     */
    protected $BilgiCekmeKodu = null;

    /**
     * @var string $BilgilendirmeKodu
     */
    protected $BilgilendirmeKodu = null;

    /**
     * @var string $EvrakIptalKodu
     */
    protected $EvrakIptalKodu = null;

    /**
     * @var string $TeslimatKodu
     */
    protected $TeslimatKodu = null;

    /**
     * @var string $ProxClassCode
     */
    protected $ProxClassCode = null;

    /**
     * @var ErisimTipi $ErisimTipi
     */
    protected $ErisimTipi = null;

    /**
     * @var GenericMusteriEntegrasyonTipi $GenericMusteriEntegrasyonTipi
     */
    protected $GenericMusteriEntegrasyonTipi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param ErisimTipi $ErisimTipi
     * @param GenericMusteriEntegrasyonTipi $GenericMusteriEntegrasyonTipi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $ErisimTipi, $GenericMusteriEntegrasyonTipi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->ErisimTipi = $ErisimTipi;
      $this->GenericMusteriEntegrasyonTipi = $GenericMusteriEntegrasyonTipi;
    }

    /**
     * @return string
     */
    public function getEntegrasyonAdi()
    {
      return $this->EntegrasyonAdi;
    }

    /**
     * @param string $EntegrasyonAdi
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setEntegrasyonAdi($EntegrasyonAdi)
    {
      $this->EntegrasyonAdi = $EntegrasyonAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebServisWsdlAdresi()
    {
      return $this->WebServisWsdlAdresi;
    }

    /**
     * @param string $WebServisWsdlAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setWebServisWsdlAdresi($WebServisWsdlAdresi)
    {
      $this->WebServisWsdlAdresi = $WebServisWsdlAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBilgiCekmeKodu()
    {
      return $this->BilgiCekmeKodu;
    }

    /**
     * @param string $BilgiCekmeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setBilgiCekmeKodu($BilgiCekmeKodu)
    {
      $this->BilgiCekmeKodu = $BilgiCekmeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getBilgilendirmeKodu()
    {
      return $this->BilgilendirmeKodu;
    }

    /**
     * @param string $BilgilendirmeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setBilgilendirmeKodu($BilgilendirmeKodu)
    {
      $this->BilgilendirmeKodu = $BilgilendirmeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakIptalKodu()
    {
      return $this->EvrakIptalKodu;
    }

    /**
     * @param string $EvrakIptalKodu
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setEvrakIptalKodu($EvrakIptalKodu)
    {
      $this->EvrakIptalKodu = $EvrakIptalKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimatKodu()
    {
      return $this->TeslimatKodu;
    }

    /**
     * @param string $TeslimatKodu
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setTeslimatKodu($TeslimatKodu)
    {
      $this->TeslimatKodu = $TeslimatKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getProxClassCode()
    {
      return $this->ProxClassCode;
    }

    /**
     * @param string $ProxClassCode
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setProxClassCode($ProxClassCode)
    {
      $this->ProxClassCode = $ProxClassCode;
      return $this;
    }

    /**
     * @return ErisimTipi
     */
    public function getErisimTipi()
    {
      return $this->ErisimTipi;
    }

    /**
     * @param ErisimTipi $ErisimTipi
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setErisimTipi($ErisimTipi)
    {
      $this->ErisimTipi = $ErisimTipi;
      return $this;
    }

    /**
     * @return GenericMusteriEntegrasyonTipi
     */
    public function getGenericMusteriEntegrasyonTipi()
    {
      return $this->GenericMusteriEntegrasyonTipi;
    }

    /**
     * @param GenericMusteriEntegrasyonTipi $GenericMusteriEntegrasyonTipi
     * @return \FurkanMeclis\SuratKargo\Data\KGenericMusteriEntegrasyonTanim
     */
    public function setGenericMusteriEntegrasyonTipi($GenericMusteriEntegrasyonTipi)
    {
      $this->GenericMusteriEntegrasyonTipi = $GenericMusteriEntegrasyonTipi;
      return $this;
    }

}
