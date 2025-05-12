<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class CurrencyConversionService
{
    /**
     * Convert amount from one currency to another
     *
     * @param float $amount
     * @param string $fromCurrency
     * @param string $toCurrency
     * @return array
     */
    public function convert($amount, $fromCurrency, $toCurrency)
    {
        // If currencies are the same, no need to convert
        if ($fromCurrency === $toCurrency) {
            return [
                'original_amount' => $amount,
                'original_currency' => $fromCurrency,
                'converted_amount' => $amount,
                'target_currency' => $toCurrency,
                'exchange_rate' => 1.0
            ];
        }

        try {
            // Get exchange rate (possibly from cache)
            $exchangeRate = $this->getExchangeRate($fromCurrency, $toCurrency);
            
            // Calculate converted amount
            $convertedAmount = $amount * $exchangeRate;
            
            Log::info('Currency conversion performed', [
                'from_currency' => $fromCurrency,
                'to_currency' => $toCurrency,
                'original_amount' => $amount,
                'exchange_rate' => $exchangeRate,
                'converted_amount' => $convertedAmount
            ]);
            
            return [
                'original_amount' => $amount,
                'original_currency' => $fromCurrency,
                'converted_amount' => $convertedAmount,
                'target_currency' => $toCurrency,
                'exchange_rate' => $exchangeRate
            ];
        } catch (\Exception $e) {
            Log::error('Currency conversion failed', [
                'from_currency' => $fromCurrency,
                'to_currency' => $toCurrency,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            
            // Return original amount if conversion fails
            return [
                'original_amount' => $amount,
                'original_currency' => $fromCurrency,
                'converted_amount' => $amount,  // Same as original as fallback
                'target_currency' => $toCurrency,
                'exchange_rate' => 1.0,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Get exchange rate from currency service with caching
     * 
     * @param string $fromCurrency
     * @param string $toCurrency
     * @return float
     */
    public function getExchangeRate($fromCurrency, $toCurrency)
    {
        // Cache key for this currency pair
        $cacheKey = "exchange_rate_{$fromCurrency}_{$toCurrency}";
        
        // Check if we have a cached rate (cached for 12 hours)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        // Get fresh exchange rate from API
        $exchangeRate = $this->fetchExchangeRateFromApi($fromCurrency, $toCurrency);
        
        // Cache the result for 12 hours
        Cache::put($cacheKey, $exchangeRate, now()->addHours(12));
        
        return $exchangeRate;
    }
    
    /**
     * Fetch exchange rate from external API without API keys
     * 
     * @param string $fromCurrency
     * @param string $toCurrency
     * @return float
     * @throws \Exception
     */
    private function fetchExchangeRateFromApi($fromCurrency, $toCurrency)
    {
        // Try multiple free APIs without API keys, in order of reliability
        
        // Option 1: FloatRates API (free, no API key needed)
        try {
            $url = "https://www.floatrates.com/daily/" . strtolower($fromCurrency) . ".json";
            $response = Http::timeout(5)->get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                $targetCurrencyKey = strtolower($toCurrency);
                
                if (isset($data[$targetCurrencyKey])) {
                    return (float)$data[$targetCurrencyKey]['rate'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('FloatRates API failed', ['error' => $e->getMessage()]);
        }
        
        // Option 2: ExchangeRate.host (free, no API key needed)
        try {
            $url = "https://api.exchangerate.host/convert?from={$fromCurrency}&to={$toCurrency}";
            $response = Http::timeout(5)->get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['result']) && $data['success'] === true) {
                    return (float)$data['result'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('ExchangeRate.host API failed', ['error' => $e->getMessage()]);
        }
        
        // Option 3: FrankfurterApp API (free, no API key needed)
        try {
            $url = "https://api.frankfurter.app/latest?from={$fromCurrency}&to={$toCurrency}";
            $response = Http::timeout(5)->get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['rates'][$toCurrency])) {
                    return (float)$data['rates'][$toCurrency];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Frankfurter API failed', ['error' => $e->getMessage()]);
        }
        
        // Option 4: European Central Bank (free, no API key, but only supports major currencies)
        try {
            $url = "https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml";
            $response = Http::timeout(5)->get($url);
            
            if ($response->successful()) {
                $xml = simplexml_load_string($response->body());
                
                // ECB rates are based on EUR
                if ($fromCurrency === 'EUR') {
                    foreach ($xml->Cube->Cube->Cube as $rate) {
                        $attributes = $rate->attributes();
                        if ((string)$attributes['currency'] === $toCurrency) {
                            return (float)$attributes['rate'];
                        }
                    }
                } elseif ($toCurrency === 'EUR') {
                    foreach ($xml->Cube->Cube->Cube as $rate) {
                        $attributes = $rate->attributes();
                        if ((string)$attributes['currency'] === $fromCurrency) {
                            return 1 / (float)$attributes['rate'];
                        }
                    }
                } else {
                    // Convert via EUR as the middle currency
                    $fromRate = 1;
                    $toRate = 1;
                    
                    foreach ($xml->Cube->Cube->Cube as $rate) {
                        $attributes = $rate->attributes();
                        $currency = (string)$attributes['currency'];
                        
                        if ($currency === $fromCurrency) {
                            $fromRate = (float)$attributes['rate'];
                        } elseif ($currency === $toCurrency) {
                            $toRate = (float)$attributes['rate'];
                        }
                    }
                    
                    if ($fromRate !== 1 && $toRate !== 1) {
                        return $toRate / $fromRate;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('ECB API failed', ['error' => $e->getMessage()]);
        }
        
        // If all APIs fail, throw exception
        throw new \Exception("Unable to get exchange rate from {$fromCurrency} to {$toCurrency}");
    }
}