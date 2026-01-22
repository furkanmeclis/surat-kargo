<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariHesabiMusteriKartBilgisi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariHesabiMusteriKartBilgisi[] $CariHesabiMusteriKartBilgisi
     */
    protected $CariHesabiMusteriKartBilgisi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariHesabiMusteriKartBilgisi[]
     */
    public function getCariHesabiMusteriKartBilgisi()
    {
      return $this->CariHesabiMusteriKartBilgisi;
    }

    /**
     * @param CariHesabiMusteriKartBilgisi[] $CariHesabiMusteriKartBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariHesabiMusteriKartBilgisi
     */
    public function setCariHesabiMusteriKartBilgisi(array $CariHesabiMusteriKartBilgisi = null)
    {
      $this->CariHesabiMusteriKartBilgisi = $CariHesabiMusteriKartBilgisi;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->CariHesabiMusteriKartBilgisi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariHesabiMusteriKartBilgisi
     */
    public function offsetGet($offset)
    {
      return $this->CariHesabiMusteriKartBilgisi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariHesabiMusteriKartBilgisi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariHesabiMusteriKartBilgisi[] = $value;
      } else {
        $this->CariHesabiMusteriKartBilgisi[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->CariHesabiMusteriKartBilgisi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariHesabiMusteriKartBilgisi Return the current element
     */
    public function current()
    {
      return current($this->CariHesabiMusteriKartBilgisi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariHesabiMusteriKartBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariHesabiMusteriKartBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->CariHesabiMusteriKartBilgisi);
    }

    /**
     * Countable implementation
     *
     * @return CariHesabiMusteriKartBilgisi Return count of elements
     */
    public function count()
    {
      return count($this->CariHesabiMusteriKartBilgisi);
    }

}
