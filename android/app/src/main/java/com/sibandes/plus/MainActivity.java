package com.sibandes.plus;

import android.Manifest;
import android.content.Context;
import android.content.SharedPreferences;
import android.content.pm.PackageManager;
import android.location.Location;
import android.location.LocationListener;
import android.location.LocationManager;
import android.os.Bundle;
import android.util.Log;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.core.app.ActivityCompat;
import androidx.core.content.ContextCompat;

import com.getcapacitor.BridgeActivity;
import com.getcapacitor.Plugin;
import com.getcapacitor.PluginCall;
import com.getcapacitor.PluginMethod;
import com.getcapacitor.annotation.CapacitorPlugin;

import org.json.JSONException;
import org.json.JSONObject;

import java.util.UUID;

public class MainActivity extends BridgeActivity {
    private static final String TAG = "SiBandesPlus";
    private static final int PERMISSION_REQUEST_CODE = 1001;
    private static final String PREFS_NAME = "SiBandesPrefs";
    private static final String KEY_USERNAME = "saved_username";
    private static final String KEY_PASSWORD = "saved_password";
    private static final String KEY_DEVICE_ID = "device_id";
    private static final String KEY_API_KEY = "api_key";

    private LocationManager locationManager;
    private Location lastKnownLocation;

    @Override
    public void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        // Register custom plugins
        registerPlugin(CredentialStoragePlugin.class);
        registerPlugin(LocationEnforcerPlugin.class);
        registerPlugin(DeviceInfoPlugin.class);

        // Initialize location manager
        locationManager = (LocationManager) getSystemService(Context.LOCATION_SERVICE);

        // Request permissions
        requestNecessaryPermissions();

        // Ensure device ID exists
        ensureDeviceId();

        Log.d(TAG, "SiBansos Desa Plus initialized");
    }

    private void requestNecessaryPermissions() {
        String[] permissions = {
                Manifest.permission.ACCESS_FINE_LOCATION,
                Manifest.permission.ACCESS_COARSE_LOCATION,
                Manifest.permission.CAMERA,
                Manifest.permission.READ_EXTERNAL_STORAGE,
                Manifest.permission.WRITE_EXTERNAL_STORAGE
        };

        boolean needsPermission = false;
        for (String permission : permissions) {
            if (ContextCompat.checkSelfPermission(this, permission) != PackageManager.PERMISSION_GRANTED) {
                needsPermission = true;
                break;
            }
        }

        if (needsPermission) {
            ActivityCompat.requestPermissions(this, permissions, PERMISSION_REQUEST_CODE);
        }
    }

    private void ensureDeviceId() {
        SharedPreferences prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        String deviceId = prefs.getString(KEY_DEVICE_ID, null);

        if (deviceId == null) {
            deviceId = UUID.randomUUID().toString();
            prefs.edit().putString(KEY_DEVICE_ID, deviceId).apply();
            Log.d(TAG, "Generated new device ID: " + deviceId);
        }
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions,
            @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);

        if (requestCode == PERMISSION_REQUEST_CODE) {
            boolean allGranted = true;
            for (int result : grantResults) {
                if (result != PackageManager.PERMISSION_GRANTED) {
                    allGranted = false;
                    break;
                }
            }

            if (allGranted) {
                Toast.makeText(this, "Semua izin diberikan", Toast.LENGTH_SHORT).show();
            } else {
                Toast.makeText(this, "Beberapa izin ditolak. Aplikasi mungkin tidak berfungsi dengan baik.",
                        Toast.LENGTH_LONG).show();
            }
        }
    }

    // Plugin untuk menyimpan kredensial
    @CapacitorPlugin(name = "CredentialStorage")
    public static class CredentialStoragePlugin extends Plugin {

        @PluginMethod
        public void saveCredentials(PluginCall call) {
            String username = call.getString("username");
            String password = call.getString("password");

            if (username == null || password == null) {
                call.reject("Username and password are required");
                return;
            }

            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            prefs.edit()
                    .putString(KEY_USERNAME, username)
                    .putString(KEY_PASSWORD, password)
                    .apply();

            call.resolve();
        }

        @PluginMethod
        public void getCredentials(PluginCall call) {
            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            String username = prefs.getString(KEY_USERNAME, null);
            String password = prefs.getString(KEY_PASSWORD, null);

            JSONObject result = new JSONObject();
            try {
                result.put("username", username != null ? username : "");
                result.put("password", password != null ? password : "");
                result.put("hasSaved", username != null && password != null);
                call.resolve(result);
            } catch (JSONException e) {
                call.reject("Error creating response", e);
            }
        }

        @PluginMethod
        public void clearCredentials(PluginCall call) {
            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            prefs.edit()
                    .remove(KEY_USERNAME)
                    .remove(KEY_PASSWORD)
                    .apply();

            call.resolve();
        }

        @PluginMethod
        public void saveApiKey(PluginCall call) {
            String apiKey = call.getString("apiKey");
            if (apiKey == null) {
                call.reject("API key is required");
                return;
            }

            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            prefs.edit().putString(KEY_API_KEY, apiKey).apply();
            call.resolve();
        }

        @PluginMethod
        public void getApiKey(PluginCall call) {
            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            String apiKey = prefs.getString(KEY_API_KEY, null);

            JSONObject result = new JSONObject();
            try {
                result.put("apiKey", apiKey != null ? apiKey : "");
                call.resolve(result);
            } catch (JSONException e) {
                call.reject("Error creating response", e);
            }
        }
    }

    // Plugin untuk memastikan lokasi aktif
    @CapacitorPlugin(name = "LocationEnforcer")
    public static class LocationEnforcerPlugin extends Plugin implements LocationListener {
        private LocationManager locationManager;

        @PluginMethod
        public void checkLocationEnabled(PluginCall call) {
            locationManager = (LocationManager) getContext().getSystemService(Context.LOCATION_SERVICE);
            boolean gpsEnabled = locationManager.isProviderEnabled(LocationManager.GPS_PROVIDER);
            boolean networkEnabled = locationManager.isProviderEnabled(LocationManager.NETWORK_PROVIDER);

            JSONObject result = new JSONObject();
            try {
                result.put("enabled", gpsEnabled || networkEnabled);
                result.put("gpsEnabled", gpsEnabled);
                result.put("networkEnabled", networkEnabled);
                call.resolve(result);
            } catch (JSONException e) {
                call.reject("Error creating response", e);
            }
        }

        @PluginMethod
        public void getCurrentLocation(PluginCall call) {
            locationManager = (LocationManager) getContext().getSystemService(Context.LOCATION_SERVICE);

            if (ActivityCompat.checkSelfPermission(getContext(),
                    Manifest.permission.ACCESS_FINE_LOCATION) != PackageManager.PERMISSION_GRANTED) {
                call.reject("Location permission not granted");
                return;
            }

            Location location = locationManager.getLastKnownLocation(LocationManager.GPS_PROVIDER);
            if (location == null) {
                location = locationManager.getLastKnownLocation(LocationManager.NETWORK_PROVIDER);
            }

            if (location != null) {
                JSONObject result = new JSONObject();
                try {
                    result.put("latitude", location.getLatitude());
                    result.put("longitude", location.getLongitude());
                    result.put("accuracy", location.getAccuracy());
                    result.put("timestamp", location.getTime());
                    call.resolve(result);
                } catch (JSONException e) {
                    call.reject("Error creating response", e);
                }
            } else {
                call.reject("Location not available");
            }
        }

        @Override
        public void onLocationChanged(Location location) {
        }

        @Override
        public void onStatusChanged(String provider, int status, Bundle extras) {
        }

        @Override
        public void onProviderEnabled(String provider) {
        }

        @Override
        public void onProviderDisabled(String provider) {
        }
    }

    // Plugin untuk mendapatkan device info
    @CapacitorPlugin(name = "DeviceInfo")
    public static class DeviceInfoPlugin extends Plugin {

        @PluginMethod
        public void getDeviceId(PluginCall call) {
            SharedPreferences prefs = getContext().getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            String deviceId = prefs.getString(KEY_DEVICE_ID, null);

            if (deviceId == null) {
                deviceId = UUID.randomUUID().toString();
                prefs.edit().putString(KEY_DEVICE_ID, deviceId).apply();
            }

            JSONObject result = new JSONObject();
            try {
                result.put("deviceId", deviceId);
                call.resolve(result);
            } catch (JSONException e) {
                call.reject("Error creating response", e);
            }
        }
    }
}
