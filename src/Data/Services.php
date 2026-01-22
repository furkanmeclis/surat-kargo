<?php

namespace FurkanMeclis\SuratKargo\Data;

class Services extends \SoapClient
{

    /**
     * @var array $classmap The defined classes
     */
    private static $classmap = array (
      'ATDisiMahalleListesi' => 'FurkanMeclis\\SuratKargo\\Generated\\ATDisiMahalleListesi',
      'ATDisiMahalleListesiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\ATDisiMahalleListesiResponse',
      'ATDisiMahalleListesiResult' => 'FurkanMeclis\\SuratKargo\\Generated\\ATDisiMahalleListesiResult',
      'Barkod' => 'FurkanMeclis\\SuratKargo\\Generated\\Barkod',
      'BarkodResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkodResponse',
      'BarkodResult' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkodResult',
      'BarkodToplu' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkodToplu',
      'ArrayOfString' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfString',
      'BarkodTopluResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkodTopluResponse',
      'BarkodTopluResult' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkodTopluResult',
      'TakipNo' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNo',
      'TakipNoResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNoResponse',
      'TakipNoResult' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNoResult',
      'TakipNoToplu' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNoToplu',
      'TakipNoTopluResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNoTopluResponse',
      'TakipNoTopluResult' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNoTopluResult',
      'GrupluTakipNo' => 'FurkanMeclis\\SuratKargo\\Generated\\GrupluTakipNo',
      'GrupluTakipNoResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GrupluTakipNoResponse',
      'GrupluTakipNoResult' => 'FurkanMeclis\\SuratKargo\\Generated\\GrupluTakipNoResult',
      'WebSiparisKoduAlicidan' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduAlicidan',
      'WebSiparisKoduAlicidanResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduAlicidanResponse',
      'WebSiparisKoduAlicidanResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduAlicidanResult',
      'WebSiparisKoduBorcludan' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduBorcludan',
      'WebSiparisKoduBorcludanResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduBorcludanResponse',
      'WebSiparisKoduBorcludanResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduBorcludanResult',
      'WebSiparisKodu' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKodu',
      'WebSiparisKoduResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduResponse',
      'WebSiparisKoduResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduResult',
      'WebSiparisKoduToplu' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduToplu',
      'WebSiparisKoduTopluResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluResponse',
      'WebSiparisKoduTopluResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluResult',
      'WebSiparisKoduTopluAlicidan' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluAlicidan',
      'WebSiparisKoduTopluAlicidanResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluAlicidanResponse',
      'WebSiparisKoduTopluAlicidanResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluAlicidanResult',
      'WebSiparisKoduTopluBorcludan' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluBorcludan',
      'WebSiparisKoduTopluBorcludanResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluBorcludanResponse',
      'WebSiparisKoduTopluBorcludanResult' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKoduTopluBorcludanResult',
      'SozlesmeyeGoreKargoTakip' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyeGoreKargoTakip',
      'SozlesmeyeGoreKargoTakipResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyeGoreKargoTakipResponse',
      'SozlesmeyeGoreKargoTakipResult' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyeGoreKargoTakipResult',
      'SozlesmeyGoreKargoTakipTarihli' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyGoreKargoTakipTarihli',
      'SozlesmeyGoreKargoTakipTarihliResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyGoreKargoTakipTarihliResponse',
      'SozlesmeyGoreKargoTakipTarihliResult' => 'FurkanMeclis\\SuratKargo\\Generated\\SozlesmeyGoreKargoTakipTarihliResult',
      'PazaryeriGonderiHareketDetayli' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriGonderiHareketDetayli',
      'PazaryeriGonderiHareketDetayliResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriGonderiHareketDetayliResponse',
      'PazaryeriGonderiHareketli' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriGonderiHareketli',
      'PazaryeriGonderiHareketliResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriGonderiHareketliResponse',
      'KargoTakipHareketDetayi' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoTakipHareketDetayi',
      'KargoTakipHareketDetayiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoTakipHareketDetayiResponse',
      'KargoTakipHareketDetayli' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoTakipHareketDetayli',
      'KargoTakipHareketDetayliResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoTakipHareketDetayliResponse',
      'EvrakBazliKargoTakipHareketDetayi' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakBazliKargoTakipHareketDetayi',
      'EvrakBazliKargoTakipHareketDetayiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakBazliKargoTakipHareketDetayiResponse',
      'BarkoddanGelenKargoDetayi' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkoddanGelenKargoDetayi',
      'BarkoddanGelenKargoDetayiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\BarkoddanGelenKargoDetayiResponse',
      'GonderilenKargoDetayi' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderilenKargoDetayi',
      'GonderilenKargoDetayiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderilenKargoDetayiResponse',
      'CargoTrackingMethod' => 'FurkanMeclis\\SuratKargo\\Generated\\CargoTrackingMethod',
      'CargoTrackingMethodResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\CargoTrackingMethodResponse',
      'PazaryeriStatuOzet' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriStatuOzet',
      'PazaryeriStatuOzetResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PazaryeriStatuOzetResponse',
      'KapidanTakip' => 'FurkanMeclis\\SuratKargo\\Generated\\KapidanTakip',
      'KapidanTakipResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KapidanTakipResponse',
      'KapidanTakipResult' => 'FurkanMeclis\\SuratKargo\\Generated\\KapidanTakipResult',
      'CariKoduveSifre' => 'FurkanMeclis\\SuratKargo\\Generated\\CariKoduveSifre',
      'CariKoduveSifreResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\CariKoduveSifreResponse',
      'CariKoduveSifreResult' => 'FurkanMeclis\\SuratKargo\\Generated\\CariKoduveSifreResult',
      'TeslimatiYapilanGuneGoreKargoBilgileri' => 'FurkanMeclis\\SuratKargo\\Generated\\TeslimatiYapilanGuneGoreKargoBilgileri',
      'TeslimatiYapilanGuneGoreKargoBilgileriResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\TeslimatiYapilanGuneGoreKargoBilgileriResponse',
      'TeslimatiYapilanGuneGoreKargoBilgileriResult' => 'FurkanMeclis\\SuratKargo\\Generated\\TeslimatiYapilanGuneGoreKargoBilgileriResult',
      'MusteriBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\MusteriBilgisi',
      'AliciBilgi' => 'FurkanMeclis\\SuratKargo\\Generated\\AliciBilgi',
      'MusteriBilgisiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\MusteriBilgisiResponse',
      'MusteriBilgisiYeni' => 'FurkanMeclis\\SuratKargo\\Generated\\MusteriBilgisiYeni',
      'MusteriBilgisiYeniResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\MusteriBilgisiYeniResponse',
      'AliciCariKoduveSifre' => 'FurkanMeclis\\SuratKargo\\Generated\\AliciCariKoduveSifre',
      'AliciCariKoduveSifreResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\AliciCariKoduveSifreResponse',
      'AliciCariKoduveSifreResult' => 'FurkanMeclis\\SuratKargo\\Generated\\AliciCariKoduveSifreResult',
      'IadeKargolar' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolar',
      'IadeKargolarResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarResponse',
      'IadeKargolarResult' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarResult',
      'IadeKargolarToplu' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarToplu',
      'IadeKargolarTopluResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarTopluResponse',
      'IadeKargolarTopluResult' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarTopluResult',
      'IadeKargolarTopluAlim' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarTopluAlim',
      'IadeKargolarTopluAlimResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarTopluAlimResponse',
      'IadeKargolarTopluAlimResult' => 'FurkanMeclis\\SuratKargo\\Generated\\IadeKargolarTopluAlimResult',
      'IvrKargomNerede' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNerede',
      'IvrKargomNeredeResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNeredeResponse',
      'IvrKargomNeredeResult' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNeredeResult',
      'IvrKargomNeredeTelNo' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNeredeTelNo',
      'IvrKargomNeredeTelNoResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNeredeTelNoResponse',
      'IvrKargomNeredeTelNoResult' => 'FurkanMeclis\\SuratKargo\\Generated\\IvrKargomNeredeTelNoResult',
      'WebSiparisKodundanKargoTeslimatBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKodundanKargoTeslimatBilgisi',
      'WebSiparisKodundanKargoTeslimatBilgisiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\WebSiparisKodundanKargoTeslimatBilgisiResponse',
      'TeslimatBilgisiSonuc' => 'FurkanMeclis\\SuratKargo\\Generated\\TeslimatBilgisiSonuc',
      'TeslimatBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\TeslimatBilgisi',
      'TakipNodanKargoTeslimatBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNodanKargoTeslimatBilgisi',
      'TakipNodanKargoTeslimatBilgisiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\TakipNodanKargoTeslimatBilgisiResponse',
      'GetEFaturaCariUyeleriList' => 'FurkanMeclis\\SuratKargo\\Generated\\GetEFaturaCariUyeleriList',
      'GetEFaturaCariUyeleriListResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GetEFaturaCariUyeleriListResponse',
      'KOdemeIslemleri' => 'FurkanMeclis\\SuratKargo\\Generated\\KOdemeIslemleri',
      'KOdemeIslemleriResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KOdemeIslemleriResponse',
      'ArrayOfOdemeIslemleri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfOdemeIslemleri',
      'OdemeIslemleri' => 'FurkanMeclis\\SuratKargo\\Generated\\OdemeIslemleri',
      'ArrayOfOdemeIslemleriDetay' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfOdemeIslemleriDetay',
      'OdemeIslemleriDetay' => 'FurkanMeclis\\SuratKargo\\Generated\\OdemeIslemleriDetay',
      'GonderiyiKargoyaGonder' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonder',
      'GonderiKargoModel' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiKargoModel',
      'GonderiyiKargoyaGonderResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonderResponse',
      'GonderiyiKargoyaGonderYeni' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonderYeni',
      'GonderiModel' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiModel',
      'GonderiyiKargoyaGonderYeniResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonderYeniResponse',
      'GonderiyiKargoyaGonderYeniSiparisBarkodOlustur' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonderYeniSiparisBarkodOlustur',
      'GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResponse',
      'MesajTipi' => 'FurkanMeclis\\SuratKargo\\Generated\\MesajTipi',
      'OrtakBarkodOlustur' => 'FurkanMeclis\\SuratKargo\\Generated\\OrtakBarkodOlustur',
      'ResultMesaj' => 'FurkanMeclis\\SuratKargo\\Generated\\ResultMesaj',
      'ArrayOfAnyType' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfAnyType',
      'OrtakBarkodOlusturResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\OrtakBarkodOlusturResponse',
      'PaletOlustur' => 'FurkanMeclis\\SuratKargo\\Generated\\PaletOlustur',
      'PaletOlusturResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PaletOlusturResponse',
      'ArrayOfIslemSonucu' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfIslemSonucu',
      'IslemSonucu' => 'FurkanMeclis\\SuratKargo\\Generated\\IslemSonucu',
      'PaletStatu' => 'FurkanMeclis\\SuratKargo\\Generated\\PaletStatu',
      'PaletOkutmaResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PaletOkutmaResponse',
      'ArrayOfSiparisBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfSiparisBilgisi',
      'SiparisBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\SiparisBilgisi',
      'ArrayOfOkutmaBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfOkutmaBilgisi',
      'OkutmaBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\OkutmaBilgisi',
      'PaletStatuResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\PaletStatuResponse',
      'KargoBarkoduSiparis' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkoduSiparis',
      'Gonderi' => 'FurkanMeclis\\SuratKargo\\Generated\\Gonderi',
      'KargoBarkod' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkod',
      'ArrayOfKargoBarkodDetay' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKargoBarkodDetay',
      'KargoBarkodDetay' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkodDetay',
      'KargoBarkoduSiparisResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkoduSiparisResponse',
      'KargoBarkoduSiparisGuncelle' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkoduSiparisGuncelle',
      'KWebGonderiGirisi' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebGonderiGirisi',
      'Entity' => 'FurkanMeclis\\SuratKargo\\Generated\\Entity',
      'BaseEntity' => 'FurkanMeclis\\SuratKargo\\Generated\\BaseEntity',
      'ValueEntity' => 'FurkanMeclis\\SuratKargo\\Generated\\ValueEntity',
      'KAraciFirmaHareket' => 'FurkanMeclis\\SuratKargo\\Generated\\KAraciFirmaHareket',
      'KCariPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KCariPointer',
      'Pointer' => 'FurkanMeclis\\SuratKargo\\Generated\\Pointer',
      'KMesafeDerecePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KMesafeDerecePointer',
      'KMesafeDerece' => 'FurkanMeclis\\SuratKargo\\Generated\\KMesafeDerece',
      'Tanim' => 'FurkanMeclis\\SuratKargo\\Generated\\Tanim',
      'Banka' => 'FurkanMeclis\\SuratKargo\\Generated\\Banka',
      'DovizliTutar' => 'FurkanMeclis\\SuratKargo\\Generated\\DovizliTutar',
      'DovizTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\DovizTuruPointer',
      'DovizTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\DovizTuru',
      'UlkePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\UlkePointer',
      'Ulke' => 'FurkanMeclis\\SuratKargo\\Generated\\Ulke',
      'KAracSozlesmeOrtak' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracSozlesmeOrtak',
      'KAdresPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAdresPointer',
      'KAdres' => 'FurkanMeclis\\SuratKargo\\Generated\\KAdres',
      'KInterlandPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KInterlandPointer',
      'KInterland' => 'FurkanMeclis\\SuratKargo\\Generated\\KInterland',
      'KAracBakimPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracBakimPointer',
      'KAracBakim' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracBakim',
      'KAracHareketPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracHareketPointer',
      'KAracHareket' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracHareket',
      'KAracKaraPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracKaraPointer',
      'KAracKara' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracKara',
      'Resimler' => 'FurkanMeclis\\SuratKargo\\Generated\\Resimler',
      'KLookupTablePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KLookupTablePointer',
      'KLookupTable' => 'FurkanMeclis\\SuratKargo\\Generated\\KLookupTable',
      'KAracSeferAyakPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracSeferAyakPointer',
      'KAracSeferAyak' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracSeferAyak',
      'KAracSeferPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracSeferPointer',
      'KAracSefer' => 'FurkanMeclis\\SuratKargo\\Generated\\KAracSefer',
      'KSurucuPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KSurucuPointer',
      'KSurucu' => 'FurkanMeclis\\SuratKargo\\Generated\\KSurucu',
      'KHatPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KHatPointer',
      'KHat' => 'FurkanMeclis\\SuratKargo\\Generated\\KHat',
      'KSubePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KSubePointer',
      'KSube' => 'FurkanMeclis\\SuratKargo\\Generated\\KSube',
      'ArrayOfKSubeBiyografisi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKSubeBiyografisi',
      'KSubeBiyografisi' => 'FurkanMeclis\\SuratKargo\\Generated\\KSubeBiyografisi',
      'KSurucuHareketPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KSurucuHareketPointer',
      'KSurucuHareket' => 'FurkanMeclis\\SuratKargo\\Generated\\KSurucuHareket',
      'KSevkAdresPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KSevkAdresPointer',
      'KSevkAdres' => 'FurkanMeclis\\SuratKargo\\Generated\\KSevkAdres',
      'KPersonelPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KPersonelPointer',
      'KullaniciPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KullaniciPointer',
      'Kullanici' => 'FurkanMeclis\\SuratKargo\\Generated\\Kullanici',
      'SirketPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SirketPointer',
      'Sirket' => 'FurkanMeclis\\SuratKargo\\Generated\\Sirket',
      'KPersonel' => 'FurkanMeclis\\SuratKargo\\Generated\\KPersonel',
      'KPersonelBase' => 'FurkanMeclis\\SuratKargo\\Generated\\KPersonelBase',
      'KVardiyaPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KVardiyaPointer',
      'KVardiya' => 'FurkanMeclis\\SuratKargo\\Generated\\KVardiya',
      'KPersonelTicariPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KPersonelTicariPointer',
      'KPersonelTicari' => 'FurkanMeclis\\SuratKargo\\Generated\\KPersonelTicari',
      'KProjePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KProjePointer',
      'KProje' => 'FurkanMeclis\\SuratKargo\\Generated\\KProje',
      'KBirimPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KBirimPointer',
      'KBirim' => 'FurkanMeclis\\SuratKargo\\Generated\\KBirim',
      'KHatNoktaPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KHatNoktaPointer',
      'KHatNokta' => 'FurkanMeclis\\SuratKargo\\Generated\\KHatNokta',
      'CariHesabiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\CariHesabiPointer',
      'CariHesabi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariHesabi',
      'Hesap' => 'FurkanMeclis\\SuratKargo\\Generated\\Hesap',
      'SerendipEntity' => 'FurkanMeclis\\SuratKargo\\Generated\\SerendipEntity',
      'KKOTaksit' => 'FurkanMeclis\\SuratKargo\\Generated\\KKOTaksit',
      'KTesellum' => 'FurkanMeclis\\SuratKargo\\Generated\\KTesellum',
      'TESFAT' => 'FurkanMeclis\\SuratKargo\\Generated\\TESFAT',
      'KEvrakAyarPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KEvrakAyarPointer',
      'KEvrakAyar' => 'FurkanMeclis\\SuratKargo\\Generated\\KEvrakAyar',
      'KHizmetPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KHizmetPointer',
      'KHizmet' => 'FurkanMeclis\\SuratKargo\\Generated\\KHizmet',
      'KSozlesmePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KSozlesmePointer',
      'KSozlesme' => 'FurkanMeclis\\SuratKargo\\Generated\\KSozlesme',
      'ArrayOfKSozlesmeBolge' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKSozlesmeBolge',
      'KSozlesmeBolge' => 'FurkanMeclis\\SuratKargo\\Generated\\KSozlesmeBolge',
      'CariFisiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\CariFisiPointer',
      'CariFisi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariFisi',
      'Evrak' => 'FurkanMeclis\\SuratKargo\\Generated\\Evrak',
      'EvrakBase' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakBase',
      'SerendipEvrakBase' => 'FurkanMeclis\\SuratKargo\\Generated\\SerendipEvrakBase',
      'EvrakTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakTuruPointer',
      'EvrakTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakTuru',
      'ModulPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\ModulPointer',
      'Modul' => 'FurkanMeclis\\SuratKargo\\Generated\\Modul',
      'BolumPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BolumPointer',
      'IsYeriPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\IsYeriPointer',
      'NesneGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\NesneGrubu',
      'GrupPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\GrupPointer',
      'FaaliyetMerkeziPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\FaaliyetMerkeziPointer',
      'FaaliyetMerkeziMaliyetHavuzuPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\FaaliyetMerkeziMaliyetHavuzuPointer',
      'FaaliyetMerkeziDagitimAnahtariPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\FaaliyetMerkeziDagitimAnahtariPointer',
      'SatisElemaniPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SatisElemaniPointer',
      'SatisElemani' => 'FurkanMeclis\\SuratKargo\\Generated\\SatisElemani',
      'AlimSatisElemani' => 'FurkanMeclis\\SuratKargo\\Generated\\AlimSatisElemani',
      'SatisPozisyonPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SatisPozisyonPointer',
      'SatisPozisyon' => 'FurkanMeclis\\SuratKargo\\Generated\\SatisPozisyon',
      'Pozisyon' => 'FurkanMeclis\\SuratKargo\\Generated\\Pozisyon',
      'HesapGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\HesapGrubu',
      'HesapTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\HesapTuruPointer',
      'HesapTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\HesapTuru',
      'HesapGrubuTanimiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\HesapGrubuTanimiPointer',
      'HesapGrubuTanimi' => 'FurkanMeclis\\SuratKargo\\Generated\\HesapGrubuTanimi',
      'ArrayOfCariFisiSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariFisiSatiri',
      'CariFisiSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\CariFisiSatiri',
      'KasaHesabiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaHesabiPointer',
      'KasaHesabi' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaHesabi',
      'Adres' => 'FurkanMeclis\\SuratKargo\\Generated\\Adres',
      'IlcePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\IlcePointer',
      'Ilce' => 'FurkanMeclis\\SuratKargo\\Generated\\Ilce',
      'IlPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\IlPointer',
      'Il' => 'FurkanMeclis\\SuratKargo\\Generated\\Il',
      'MuhasebeHesabiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesabiPointer',
      'KasaMuhasebeHesapSablonuPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaMuhasebeHesapSablonuPointer',
      'KasaMuhasebeHesapSablonu' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaMuhasebeHesapSablonu',
      'MuhasebeHesapSablonuBase' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesapSablonuBase',
      'BankaHesabiMuhasebeHesapSablonu' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabiMuhasebeHesapSablonu',
      'ArrayOfBankaHesabiMuhasebeSablonuSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfBankaHesabiMuhasebeSablonuSatiri',
      'BankaHesabiMuhasebeSablonuSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabiMuhasebeSablonuSatiri',
      'MuhasebeSablonuSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeSablonuSatiri',
      'MuhasebelestirmeHesapTipiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebelestirmeHesapTipiPointer',
      'MuhasebelestirmeHesapTipi' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebelestirmeHesapTipi',
      'ArrayOfMuhasebelestirmeGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfMuhasebelestirmeGrubu',
      'MuhasebelestirmeGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebelestirmeGrubu',
      'KasaMuhasebeSablonuSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaMuhasebeSablonuSatiri',
      'BankaHesabiMuhasebeHesapSablonuPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabiMuhasebeHesapSablonuPointer',
      'ArrayOfKasaMuhasebeSablonuSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKasaMuhasebeSablonuSatiri',
      'ArrayOfKasaHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKasaHesabiBakiye',
      'KasaHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\KasaHesabiBakiye',
      'Bakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\Bakiye',
      'BankaHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabiBakiye',
      'BankaHesabiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabiPointer',
      'BankaHesabi' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaHesabi',
      'BankaSubesiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaSubesiPointer',
      'BankaSubesi' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaSubesi',
      'BankaPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BankaPointer',
      'Iletisim' => 'FurkanMeclis\\SuratKargo\\Generated\\Iletisim',
      'ArrayOfBankaHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfBankaHesabiBakiye',
      'MuhasebeHesabiBakiyesi' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesabiBakiyesi',
      'CariHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\CariHesabiBakiye',
      'YetkiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\YetkiPointer',
      'Yetki' => 'FurkanMeclis\\SuratKargo\\Generated\\Yetki',
      'OdemePlaniPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\OdemePlaniPointer',
      'OdemePlani' => 'FurkanMeclis\\SuratKargo\\Generated\\OdemePlani',
      'ArrayOfOdemePlaniSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfOdemePlaniSatiri',
      'OdemePlaniSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\OdemePlaniSatiri',
      'EvrakIslemTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakIslemTuruPointer',
      'EvrakIslemTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\EvrakIslemTuru',
      'MuhasebeHesabi' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesabi',
      'MuhasebeHesapTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesapTuruPointer',
      'MuhasebeHesapTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\MuhasebeHesapTuru',
      'ArrayOfMuhasebeHesabiBakiyesi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfMuhasebeHesabiBakiyesi',
      'PYProjePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\PYProjePointer',
      'PYProje' => 'FurkanMeclis\\SuratKargo\\Generated\\PYProje',
      'MLYPersonelFaaliyetPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\MLYPersonelFaaliyetPointer',
      'MLYPersonelFaaliyet' => 'FurkanMeclis\\SuratKargo\\Generated\\MLYPersonelFaaliyet',
      'MaliyetBaseEntity' => 'FurkanMeclis\\SuratKargo\\Generated\\MaliyetBaseEntity',
      'MLYAnaFaaliyetGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\MLYAnaFaaliyetGrubu',
      'MLYPersonelFaaliyetSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\MLYPersonelFaaliyetSatiri',
      'ArrayOfMLYPersonelFaaliyetSatiri' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfMLYPersonelFaaliyetSatiri',
      'SatisFaturasiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SatisFaturasiPointer',
      'ArrayOfCariFisiIlgiliAlimEvragi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariFisiIlgiliAlimEvragi',
      'CariFisiIlgiliAlimEvragi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariFisiIlgiliAlimEvragi',
      'SatinalmaFaturasiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SatinalmaFaturasiPointer',
      'SatinalmaSiparisPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SatinalmaSiparisPointer',
      'CariFisiSatiriPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\CariFisiSatiriPointer',
      'KYurtDisiFirmaTanimlamaPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KYurtDisiFirmaTanimlamaPointer',
      'KYurtDisiFirmaTanimlama' => 'FurkanMeclis\\SuratKargo\\Generated\\KYurtDisiFirmaTanimlama',
      'KCariMailPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KCariMailPointer',
      'KCariMail' => 'FurkanMeclis\\SuratKargo\\Generated\\KCariMail',
      'ArrayOfKEkHizmet' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKEkHizmet',
      'KEkHizmet' => 'FurkanMeclis\\SuratKargo\\Generated\\KEkHizmet',
      'ArrayOfKSubePointer' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKSubePointer',
      'ArrayOfKFaturaTesellumEkHizmet' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKFaturaTesellumEkHizmet',
      'KFaturaTesellumEkHizmet' => 'FurkanMeclis\\SuratKargo\\Generated\\KFaturaTesellumEkHizmet',
      'KEkHizmetPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KEkHizmetPointer',
      'KFaturaPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KFaturaPointer',
      'KFatura' => 'FurkanMeclis\\SuratKargo\\Generated\\KFatura',
      'dtTesellumObjId' => 'FurkanMeclis\\SuratKargo\\Generated\\dtTesellumObjId',
      'KTesellumPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KTesellumPointer',
      'KFaturaEkBilgi' => 'FurkanMeclis\\SuratKargo\\Generated\\KFaturaEkBilgi',
      'KKargoTeslimatPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargoTeslimatPointer',
      'KKargoTeslimat' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargoTeslimat',
      'KKargoPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargoPointer',
      'KKargo' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargo',
      'KKargoHareketPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargoHareketPointer',
      'KKargoHareket' => 'FurkanMeclis\\SuratKargo\\Generated\\KKargoHareket',
      'KElemanPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KElemanPointer',
      'KEleman' => 'FurkanMeclis\\SuratKargo\\Generated\\KEleman',
      'KDonemPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KDonemPointer',
      'KDonem' => 'FurkanMeclis\\SuratKargo\\Generated\\KDonem',
      'KEvrakIptalPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KEvrakIptalPointer',
      'KEvrakIptal' => 'FurkanMeclis\\SuratKargo\\Generated\\KEvrakIptal',
      'SubeSeriZimmetPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SubeSeriZimmetPointer',
      'SubeSeriZimmet' => 'FurkanMeclis\\SuratKargo\\Generated\\SubeSeriZimmet',
      'SeriZimmet' => 'FurkanMeclis\\SuratKargo\\Generated\\SeriZimmet',
      'KDesiKgKontrolPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KDesiKgKontrolPointer',
      'KDesiKgKontrol' => 'FurkanMeclis\\SuratKargo\\Generated\\KDesiKgKontrol',
      'KPazarlamaciPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KPazarlamaciPointer',
      'KPazarlamaci' => 'FurkanMeclis\\SuratKargo\\Generated\\KPazarlamaci',
      'ArrayOfKTesFatProforma' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKTesFatProforma',
      'KTesFatProforma' => 'FurkanMeclis\\SuratKargo\\Generated\\KTesFatProforma',
      'KKOCariHareketiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KKOCariHareketiPointer',
      'KKOCariHareketi' => 'FurkanMeclis\\SuratKargo\\Generated\\KKOCariHareketi',
      'KKOTaksitPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KKOTaksitPointer',
      'KMusteriEntegrasyon' => 'FurkanMeclis\\SuratKargo\\Generated\\KMusteriEntegrasyon',
      'KGenericMusteriEntegrasyonTanim' => 'FurkanMeclis\\SuratKargo\\Generated\\KGenericMusteriEntegrasyonTanim',
      'KWebGonderiGirisiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebGonderiGirisiPointer',
      'ArrayOfKKargo' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKKargo',
      'ArrayOfPaketZimmet' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfPaketZimmet',
      'PaketZimmet' => 'FurkanMeclis\\SuratKargo\\Generated\\PaketZimmet',
      'ArrayOfKCariSozlesmeAnalizRaporu' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKCariSozlesmeAnalizRaporu',
      'KCariSozlesmeAnalizRaporu' => 'FurkanMeclis\\SuratKargo\\Generated\\KCariSozlesmeAnalizRaporu',
      'KTesellumEkBilgi' => 'FurkanMeclis\\SuratKargo\\Generated\\KTesellumEkBilgi',
      'EFaturaCariHesabi' => 'FurkanMeclis\\SuratKargo\\Generated\\EFaturaCariHesabi',
      'EIhracatOdemeSekli' => 'FurkanMeclis\\SuratKargo\\Generated\\EIhracatOdemeSekli',
      'EIhracatOdemeBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\EIhracatOdemeBilgisi',
      'CariSevkAdresi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariSevkAdresi',
      'CariHesabiMusteriKartBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariHesabiMusteriKartBilgisi',
      'CariHesabiKartBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariHesabiKartBilgisi',
      'Belge' => 'FurkanMeclis\\SuratKargo\\Generated\\Belge',
      'CariBelgesi' => 'FurkanMeclis\\SuratKargo\\Generated\\CariBelgesi',
      'BtcBMTPazarlamaGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcBMTPazarlamaGrubu',
      'BtcButcePazarlamaGrubuPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcButcePazarlamaGrubuPointer',
      'BtcButcePazarlamaGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcButcePazarlamaGrubu',
      'ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi',
      'BtcButcePazarlamaGrubuIsYeriBolgesi' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcButcePazarlamaGrubuIsYeriBolgesi',
      'IsYeriBolgesiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\IsYeriBolgesiPointer',
      'IsYeriBolgesi' => 'FurkanMeclis\\SuratKargo\\Generated\\IsYeriBolgesi',
      'BtcBMTPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcBMTPointer',
      'BtcBMT' => 'FurkanMeclis\\SuratKargo\\Generated\\BtcBMT',
      'ArrayOfBtcBMTPazarlamaGrubu' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfBtcBMTPazarlamaGrubu',
      'RiskKontrol' => 'FurkanMeclis\\SuratKargo\\Generated\\RiskKontrol',
      'ArrayOfCariHesabiBakiye' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariHesabiBakiye',
      'RiskKontrolPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\RiskKontrolPointer',
      'ArrayOfCariBelgesi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariBelgesi',
      'ArrayOfCariHesabiKartBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariHesabiKartBilgisi',
      'ArrayOfCariHesabiMusteriKartBilgisi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariHesabiMusteriKartBilgisi',
      'SevkiyatTuruPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\SevkiyatTuruPointer',
      'SevkiyatTuru' => 'FurkanMeclis\\SuratKargo\\Generated\\SevkiyatTuru',
      'CariZiyaretSikligiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\CariZiyaretSikligiPointer',
      'ArrayOfCariSevkAdresi' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfCariSevkAdresi',
      'KVergiDairesi' => 'FurkanMeclis\\SuratKargo\\Generated\\KVergiDairesi',
      'KVergiDairesiPointer' => 'FurkanMeclis\\SuratKargo\\Generated\\KVergiDairesiPointer',
      'KCari' => 'FurkanMeclis\\SuratKargo\\Generated\\KCari',
      'ArrayOfKCariMail' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKCariMail',
      'ArrayOfLong' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfLong',
      'SistemBilgileri' => 'FurkanMeclis\\SuratKargo\\Generated\\SistemBilgileri',
      'KWebGonderiGirisiKargo' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebGonderiGirisiKargo',
      'KWebGonderenDepartman' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebGonderenDepartman',
      'KWebKullanici' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebKullanici',
      'KWebCari' => 'FurkanMeclis\\SuratKargo\\Generated\\KWebCari',
      'ArrayOfKWebGonderiGirisiKargo' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfKWebGonderiGirisiKargo',
      'KargoBarkoduSiparisGuncelleResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkoduSiparisGuncelleResponse',
      'KargoBarkodu' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkodu',
      'KargoBarkoduResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargoBarkoduResponse',
      'GonderiSil' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiSil',
      'GonderiSilResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\GonderiSilResponse',
      'KargomNeredeDetay' => 'FurkanMeclis\\SuratKargo\\Generated\\KargomNeredeDetay',
      'KargomNeredeDetayResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\KargomNeredeDetayResponse',
      'BirimBazliKargoDetayi' => 'FurkanMeclis\\SuratKargo\\Generated\\BirimBazliKargoDetayi',
      'BirimBazliKargoDetayiResponse' => 'FurkanMeclis\\SuratKargo\\Generated\\BirimBazliKargoDetayiResponse',
      'ArrayOfBirimResponseModel' => 'FurkanMeclis\\SuratKargo\\Generated\\ArrayOfBirimResponseModel',
      'BirimResponseModel' => 'FurkanMeclis\\SuratKargo\\Generated\\BirimResponseModel',
    );

    /**
     * @param array $options A array of config values
     * @param string $wsdl The wsdl file to use
     */
    public function __construct(array $options = array(), $wsdl = null)
    {
      foreach (self::$classmap as $key => $value) {
        if (!isset($options['classmap'][$key])) {
          $options['classmap'][$key] = $value;
        }
      }
      $options = array_merge(array (
      'features' => 1,
    ), $options);
      if (!$wsdl) {
        $wsdl = '/Users/furkanmeclis/Documents/Herd/laravel-surat-kargo/packages/surat-kargo/services.xml';
      }
      parent::__construct($wsdl, $options);
    }

    /**
     * @param ATDisiMahalleListesi $parameters
     * @return ATDisiMahalleListesiResponse
     */
    public function ATDisiMahalleListesi(ATDisiMahalleListesi $parameters)
    {
      return $this->__soapCall('ATDisiMahalleListesi', array($parameters));
    }

    /**
     * @param Barkod $parameters
     * @return BarkodResponse
     */
    public function Barkod(Barkod $parameters)
    {
      return $this->__soapCall('Barkod', array($parameters));
    }

    /**
     * @param BarkodToplu $parameters
     * @return BarkodTopluResponse
     */
    public function BarkodToplu(BarkodToplu $parameters)
    {
      return $this->__soapCall('BarkodToplu', array($parameters));
    }

    /**
     * @param TakipNo $parameters
     * @return TakipNoResponse
     */
    public function TakipNo(TakipNo $parameters)
    {
      return $this->__soapCall('TakipNo', array($parameters));
    }

    /**
     * @param TakipNoToplu $parameters
     * @return TakipNoTopluResponse
     */
    public function TakipNoToplu(TakipNoToplu $parameters)
    {
      return $this->__soapCall('TakipNoToplu', array($parameters));
    }

    /**
     * @param GrupluTakipNo $parameters
     * @return GrupluTakipNoResponse
     */
    public function GrupluTakipNo(GrupluTakipNo $parameters)
    {
      return $this->__soapCall('GrupluTakipNo', array($parameters));
    }

    /**
     * @param WebSiparisKoduAlicidan $parameters
     * @return WebSiparisKoduAlicidanResponse
     */
    public function WebSiparisKoduAlicidan(WebSiparisKoduAlicidan $parameters)
    {
      return $this->__soapCall('WebSiparisKoduAlicidan', array($parameters));
    }

    /**
     * @param WebSiparisKoduBorcludan $parameters
     * @return WebSiparisKoduBorcludanResponse
     */
    public function WebSiparisKoduBorcludan(WebSiparisKoduBorcludan $parameters)
    {
      return $this->__soapCall('WebSiparisKoduBorcludan', array($parameters));
    }

    /**
     * @param WebSiparisKodu $parameters
     * @return WebSiparisKoduResponse
     */
    public function WebSiparisKodu(WebSiparisKodu $parameters)
    {
      return $this->__soapCall('WebSiparisKodu', array($parameters));
    }

    /**
     * @param WebSiparisKoduToplu $parameters
     * @return WebSiparisKoduTopluResponse
     */
    public function WebSiparisKoduToplu(WebSiparisKoduToplu $parameters)
    {
      return $this->__soapCall('WebSiparisKoduToplu', array($parameters));
    }

    /**
     * @param WebSiparisKoduTopluAlicidan $parameters
     * @return WebSiparisKoduTopluAlicidanResponse
     */
    public function WebSiparisKoduTopluAlicidan(WebSiparisKoduTopluAlicidan $parameters)
    {
      return $this->__soapCall('WebSiparisKoduTopluAlicidan', array($parameters));
    }

    /**
     * @param WebSiparisKoduTopluBorcludan $parameters
     * @return WebSiparisKoduTopluBorcludanResponse
     */
    public function WebSiparisKoduTopluBorcludan(WebSiparisKoduTopluBorcludan $parameters)
    {
      return $this->__soapCall('WebSiparisKoduTopluBorcludan', array($parameters));
    }

    /**
     * @param SozlesmeyeGoreKargoTakip $parameters
     * @return SozlesmeyeGoreKargoTakipResponse
     */
    public function SozlesmeyeGoreKargoTakip(SozlesmeyeGoreKargoTakip $parameters)
    {
      return $this->__soapCall('SozlesmeyeGoreKargoTakip', array($parameters));
    }

    /**
     * @param SozlesmeyGoreKargoTakipTarihli $parameters
     * @return SozlesmeyGoreKargoTakipTarihliResponse
     */
    public function SozlesmeyGoreKargoTakipTarihli(SozlesmeyGoreKargoTakipTarihli $parameters)
    {
      return $this->__soapCall('SozlesmeyGoreKargoTakipTarihli', array($parameters));
    }

    /**
     * @param PazaryeriGonderiHareketDetayli $parameters
     * @return PazaryeriGonderiHareketDetayliResponse
     */
    public function PazaryeriGonderiHareketDetayli(PazaryeriGonderiHareketDetayli $parameters)
    {
      return $this->__soapCall('PazaryeriGonderiHareketDetayli', array($parameters));
    }

    /**
     * @param PazaryeriGonderiHareketli $parameters
     * @return PazaryeriGonderiHareketliResponse
     */
    public function PazaryeriGonderiHareketli(PazaryeriGonderiHareketli $parameters)
    {
      return $this->__soapCall('PazaryeriGonderiHareketli', array($parameters));
    }

    /**
     * @param KargoTakipHareketDetayi $parameters
     * @return KargoTakipHareketDetayiResponse
     */
    public function KargoTakipHareketDetayi(KargoTakipHareketDetayi $parameters)
    {
      return $this->__soapCall('KargoTakipHareketDetayi', array($parameters));
    }

    /**
     * @param KargoTakipHareketDetayli $parameters
     * @return KargoTakipHareketDetayliResponse
     */
    public function KargoTakipHareketDetayli(KargoTakipHareketDetayli $parameters)
    {
      return $this->__soapCall('KargoTakipHareketDetayli', array($parameters));
    }

    /**
     * @param EvrakBazliKargoTakipHareketDetayi $parameters
     * @return EvrakBazliKargoTakipHareketDetayiResponse
     */
    public function EvrakBazliKargoTakipHareketDetayi(EvrakBazliKargoTakipHareketDetayi $parameters)
    {
      return $this->__soapCall('EvrakBazliKargoTakipHareketDetayi', array($parameters));
    }

    /**
     * @param BarkoddanGelenKargoDetayi $parameters
     * @return BarkoddanGelenKargoDetayiResponse
     */
    public function BarkoddanGelenKargoDetayi(BarkoddanGelenKargoDetayi $parameters)
    {
      return $this->__soapCall('BarkoddanGelenKargoDetayi', array($parameters));
    }

    /**
     * @param GonderilenKargoDetayi $parameters
     * @return GonderilenKargoDetayiResponse
     */
    public function GonderilenKargoDetayi(GonderilenKargoDetayi $parameters)
    {
      return $this->__soapCall('GonderilenKargoDetayi', array($parameters));
    }

    /**
     * @param CargoTrackingMethod $parameters
     * @return CargoTrackingMethodResponse
     */
    public function CargoTrackingMethod(CargoTrackingMethod $parameters)
    {
      return $this->__soapCall('CargoTrackingMethod', array($parameters));
    }

    /**
     * @param PazaryeriStatuOzet $parameters
     * @return PazaryeriStatuOzetResponse
     */
    public function PazaryeriStatuOzet(PazaryeriStatuOzet $parameters)
    {
      return $this->__soapCall('PazaryeriStatuOzet', array($parameters));
    }

    /**
     * @param KapidanTakip $parameters
     * @return KapidanTakipResponse
     */
    public function KapidanTakip(KapidanTakip $parameters)
    {
      return $this->__soapCall('KapidanTakip', array($parameters));
    }

    /**
     * @param CariKoduveSifre $parameters
     * @return CariKoduveSifreResponse
     */
    public function CariKoduveSifre(CariKoduveSifre $parameters)
    {
      return $this->__soapCall('CariKoduveSifre', array($parameters));
    }

    /**
     * @param TeslimatiYapilanGuneGoreKargoBilgileri $parameters
     * @return TeslimatiYapilanGuneGoreKargoBilgileriResponse
     */
    public function TeslimatiYapilanGuneGoreKargoBilgileri(TeslimatiYapilanGuneGoreKargoBilgileri $parameters)
    {
      return $this->__soapCall('TeslimatiYapilanGuneGoreKargoBilgileri', array($parameters));
    }

    /**
     * @param MusteriBilgisi $parameters
     * @return MusteriBilgisiResponse
     */
    public function MusteriBilgisi(MusteriBilgisi $parameters)
    {
      return $this->__soapCall('MusteriBilgisi', array($parameters));
    }

    /**
     * @param MusteriBilgisiYeni $parameters
     * @return MusteriBilgisiYeniResponse
     */
    public function MusteriBilgisiYeni(MusteriBilgisiYeni $parameters)
    {
      return $this->__soapCall('MusteriBilgisiYeni', array($parameters));
    }

    /**
     * @param AliciCariKoduveSifre $parameters
     * @return AliciCariKoduveSifreResponse
     */
    public function AliciCariKoduveSifre(AliciCariKoduveSifre $parameters)
    {
      return $this->__soapCall('AliciCariKoduveSifre', array($parameters));
    }

    /**
     * @param IadeKargolar $parameters
     * @return IadeKargolarResponse
     */
    public function IadeKargolar(IadeKargolar $parameters)
    {
      return $this->__soapCall('IadeKargolar', array($parameters));
    }

    /**
     * @param IadeKargolarToplu $parameters
     * @return IadeKargolarTopluResponse
     */
    public function IadeKargolarToplu(IadeKargolarToplu $parameters)
    {
      return $this->__soapCall('IadeKargolarToplu', array($parameters));
    }

    /**
     * @param IadeKargolarTopluAlim $parameters
     * @return IadeKargolarTopluAlimResponse
     */
    public function IadeKargolarTopluAlim(IadeKargolarTopluAlim $parameters)
    {
      return $this->__soapCall('IadeKargolarTopluAlim', array($parameters));
    }

    /**
     * @param IvrKargomNerede $parameters
     * @return IvrKargomNeredeResponse
     */
    public function IvrKargomNerede(IvrKargomNerede $parameters)
    {
      return $this->__soapCall('IvrKargomNerede', array($parameters));
    }

    /**
     * @param IvrKargomNeredeTelNo $parameters
     * @return IvrKargomNeredeTelNoResponse
     */
    public function IvrKargomNeredeTelNo(IvrKargomNeredeTelNo $parameters)
    {
      return $this->__soapCall('IvrKargomNeredeTelNo', array($parameters));
    }

    /**
     * @param WebSiparisKodundanKargoTeslimatBilgisi $parameters
     * @return WebSiparisKodundanKargoTeslimatBilgisiResponse
     */
    public function WebSiparisKodundanKargoTeslimatBilgisi(WebSiparisKodundanKargoTeslimatBilgisi $parameters)
    {
      return $this->__soapCall('WebSiparisKodundanKargoTeslimatBilgisi', array($parameters));
    }

    /**
     * @param TakipNodanKargoTeslimatBilgisi $parameters
     * @return TakipNodanKargoTeslimatBilgisiResponse
     */
    public function TakipNodanKargoTeslimatBilgisi(TakipNodanKargoTeslimatBilgisi $parameters)
    {
      return $this->__soapCall('TakipNodanKargoTeslimatBilgisi', array($parameters));
    }

    /**
     * @param GetEFaturaCariUyeleriList $parameters
     * @return GetEFaturaCariUyeleriListResponse
     */
    public function GetEFaturaCariUyeleriList(GetEFaturaCariUyeleriList $parameters)
    {
      return $this->__soapCall('GetEFaturaCariUyeleriList', array($parameters));
    }

    /**
     * @param KOdemeIslemleri $parameters
     * @return KOdemeIslemleriResponse
     */
    public function KOdemeIslemleri(KOdemeIslemleri $parameters)
    {
      return $this->__soapCall('KOdemeIslemleri', array($parameters));
    }

    /**
     * @param GonderiyiKargoyaGonder $parameters
     * @return GonderiyiKargoyaGonderResponse
     */
    public function GonderiyiKargoyaGonder(GonderiyiKargoyaGonder $parameters)
    {
      return $this->__soapCall('GonderiyiKargoyaGonder', array($parameters));
    }

    /**
     * @param GonderiyiKargoyaGonderYeni $parameters
     * @return GonderiyiKargoyaGonderYeniResponse
     */
    public function GonderiyiKargoyaGonderYeni(GonderiyiKargoyaGonderYeni $parameters)
    {
      return $this->__soapCall('GonderiyiKargoyaGonderYeni', array($parameters));
    }

    /**
     * @param GonderiyiKargoyaGonderYeniSiparisBarkodOlustur $parameters
     * @return GonderiyiKargoyaGonderYeniSiparisBarkodOlusturResponse
     */
    public function GonderiyiKargoyaGonderYeniSiparisBarkodOlustur(GonderiyiKargoyaGonderYeniSiparisBarkodOlustur $parameters)
    {
      return $this->__soapCall('GonderiyiKargoyaGonderYeniSiparisBarkodOlustur', array($parameters));
    }

    /**
     * @param OrtakBarkodOlustur $parameters
     * @return OrtakBarkodOlusturResponse
     */
    public function OrtakBarkodOlustur(OrtakBarkodOlustur $parameters)
    {
      return $this->__soapCall('OrtakBarkodOlustur', array($parameters));
    }

    /**
     * Yetki Bazlıdır...
     *
     * @param PaletOlustur $parameters
     * @return PaletOlusturResponse
     */
    public function PaletOlustur(PaletOlustur $parameters)
    {
      return $this->__soapCall('PaletOlustur', array($parameters));
    }

    /**
     * Yetki Bazlıdır...
     *
     * @param PaletStatu $parameters
     * @return PaletStatuResponse
     */
    public function PaletStatu(PaletStatu $parameters)
    {
      return $this->__soapCall('PaletStatu', array($parameters));
    }

    /**
     * @param KargoBarkoduSiparis $parameters
     * @return KargoBarkoduSiparisResponse
     */
    public function KargoBarkoduSiparis(KargoBarkoduSiparis $parameters)
    {
      return $this->__soapCall('KargoBarkoduSiparis', array($parameters));
    }

    /**
     * @param KargoBarkoduSiparisGuncelle $parameters
     * @return KargoBarkoduSiparisGuncelleResponse
     */
    public function KargoBarkoduSiparisGuncelle(KargoBarkoduSiparisGuncelle $parameters)
    {
      return $this->__soapCall('KargoBarkoduSiparisGuncelle', array($parameters));
    }

    /**
     * @param KargoBarkodu $parameters
     * @return KargoBarkoduResponse
     */
    public function KargoBarkodu(KargoBarkodu $parameters)
    {
      return $this->__soapCall('KargoBarkodu', array($parameters));
    }

    /**
     * @param GonderiSil $parameters
     * @return GonderiSilResponse
     */
    public function GonderiSil(GonderiSil $parameters)
    {
      return $this->__soapCall('GonderiSil', array($parameters));
    }

    /**
     * @param KargomNeredeDetay $parameters
     * @return KargomNeredeDetayResponse
     */
    public function KargomNeredeDetay(KargomNeredeDetay $parameters)
    {
      return $this->__soapCall('KargomNeredeDetay', array($parameters));
    }

    /**
     * @param BirimBazliKargoDetayi $parameters
     * @return BirimBazliKargoDetayiResponse
     */
    public function GetBirimBazliKargoDetayi(BirimBazliKargoDetayi $parameters)
    {
      return $this->__soapCall('GetBirimBazliKargoDetayi', array($parameters));
    }

}
