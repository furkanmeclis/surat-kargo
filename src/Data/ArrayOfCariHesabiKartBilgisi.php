<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfCariHesabiKartBilgisi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var CariHesabiKartBilgisi[] $CariHesabiKartBilgisi
     */
    protected $CariHesabiKartBilgisi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return CariHesabiKartBilgisi[]
     */
    public function getCariHesabiKartBilgisi()
    {
      return $this->CariHesabiKartBilgisi;
    }

    /**
     * @param CariHesabiKartBilgisi[] $CariHesabiKartBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfCariHesabiKartBilgisi
     */
    public function setCariHesabiKartBilgisi(array $CariHesabiKartBilgisi = null)
    {
      $this->CariHesabiKartBilgisi = $CariHesabiKartBilgisi;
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
      return isset($this->CariHesabiKartBilgisi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return CariHesabiKartBilgisi
     */
    public function offsetGet($offset)
    {
      return $this->CariHesabiKartBilgisi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param CariHesabiKartBilgisi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->CariHesabiKartBilgisi[] = $value;
      } else {
        $this->CariHesabiKartBilgisi[$offset] = $value;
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
      unset($this->CariHesabiKartBilgisi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return CariHesabiKartBilgisi Return the current element
     */
    public function current()
    {
      return current($this->CariHesabiKartBilgisi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->CariHesabiKartBilgisi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->CariHesabiKartBilgisi);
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
      reset($this->CariHesabiKartBilgisi);
    }

    /**
     * Countable implementation
     *
     * @return CariHesabiKartBilgisi Return count of elements
     */
    public function count()
    {
      return count($this->CariHesabiKartBilgisi);
    }

}
