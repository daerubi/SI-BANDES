// ============================================
// CMS PENDATAAN BANTUAN SOSIAL DESA
// MongoDB Schema for GPS & Mobile Data
// Version: 1.0.0
// ============================================

// Connect to database
use bansos_desa;

// ============================================
// GPS LOCATIONS COLLECTION
// ============================================
db.createCollection("gps_locations", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["user_id", "latitude", "longitude", "timestamp"],
      properties: {
        user_id: {
          bsonType: "string",
          description: "User ID from MySQL users table"
        },
        latitude: {
          bsonType: "double",
          minimum: -90,
          maximum: 90,
          description: "GPS Latitude"
        },
        longitude: {
          bsonType: "double",
          minimum: -180,
          maximum: 180,
          description: "GPS Longitude"
        },
        altitude: {
          bsonType: "double",
          description: "Altitude in meters"
        },
        accuracy: {
          bsonType: "double",
          description: "GPS accuracy in meters"
        },
        speed: {
          bsonType: "double",
          description: "Speed in m/s"
        },
        bearing: {
          bsonType: "double",
          description: "Bearing in degrees"
        },
        timestamp: {
          bsonType: "date",
          description: "Timestamp when location was captured"
        },
        activity_type: {
          bsonType: "string",
          enum: ["still", "walking", "running", "driving", "unknown"],
          description: "Type of activity detected"
        },
        battery_level: {
          bsonType: "int",
          minimum: 0,
          maximum: 100,
          description: "Device battery level"
        },
        device_info: {
          bsonType: "object",
          properties: {
            device_id: { bsonType: "string" },
            model: { bsonType: "string" },
            os_version: { bsonType: "string" },
            app_version: { bsonType: "string" }
          }
        },
        photo_references: {
          bsonType: "array",
          items: {
            bsonType: "string"
          },
          description: "Array of photo IDs taken at this location"
        },
        usulan_id: {
          bsonType: "string",
          description: "Related usulan bantuan ID"
        },
        synced: {
          bsonType: "bool",
          description: "Whether this location has been synced to server"
        },
        created_at: {
          bsonType: "date"
        }
      }
    }
  }
});

// Create indexes for gps_locations
db.gps_locations.createIndex({ user_id: 1, timestamp: -1 });
db.gps_locations.createIndex({ location: "2dsphere" });
db.gps_locations.createIndex({ timestamp: -1 });
db.gps_locations.createIndex({ usulan_id: 1 });
db.gps_locations.createIndex({ synced: 1 });

// Create 2dsphere index for geospatial queries
db.gps_locations.createIndex({
  location: "2dsphere"
});

// ============================================
// MOBILE PHOTOS COLLECTION
// ============================================
db.createCollection("mobile_photos", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["user_id", "photo_path", "timestamp"],
      properties: {
        user_id: {
          bsonType: "string",
          description: "User ID from MySQL users table"
        },
        photo_path: {
          bsonType: "string",
          description: "Path to photo file"
        },
        thumbnail_path: {
          bsonType: "string",
          description: "Path to thumbnail"
        },
        original_size: {
          bsonType: "long",
          description: "Original file size in bytes"
        },
        compressed_size: {
          bsonType: "long",
          description: "Compressed file size in bytes"
        },
        gps_data: {
          bsonType: "object",
          properties: {
            latitude: { bsonType: "double" },
            longitude: { bsonType: "double" },
            altitude: { bsonType: "double" },
            accuracy: { bsonType: "double" },
            location: {
              bsonType: "object",
              properties: {
                type: { enum: ["Point"] },
                coordinates: {
                  bsonType: "array",
                  minItems: 2,
                  maxItems: 2
                }
              }
            }
          }
        },
        exif_data: {
          bsonType: "object",
          description: "EXIF metadata from photo"
        },
        tags: {
          bsonType: "array",
          items: {
            bsonType: "string"
          },
          description: "Photo tags"
        },
        photo_type: {
          bsonType: "string",
          enum: ["ktp", "kk", "rumah_depan", "rumah_dalam", "lainnya"],
          description: "Type of photo"
        },
        related_usulan_id: {
          bsonType: "string",
          description: "Related usulan bantuan ID"
        },
        sync_status: {
          bsonType: "string",
          enum: ["pending", "uploading", "uploaded", "failed"],
          description: "Sync status"
        },
        cloud_urls: {
          bsonType: "object",
          description: "URLs from cloud storage providers"
        },
        timestamp: {
          bsonType: "date",
          description: "When photo was taken"
        },
        uploaded_at: {
          bsonType: "date",
          description: "When photo was uploaded"
        },
        created_at: {
          bsonType: "date"
        }
      }
    }
  }
});

// Create indexes for mobile_photos
db.mobile_photos.createIndex({ user_id: 1 });
db.mobile_photos.createIndex({ timestamp: -1 });
db.mobile_photos.createIndex({ "gps_data.location": "2dsphere" });
db.mobile_photos.createIndex({ sync_status: 1 });
db.mobile_photos.createIndex({ related_usulan_id: 1 });
db.mobile_photos.createIndex({ photo_type: 1 });

// ============================================
// MOBILE SESSIONS COLLECTION
// ============================================
db.createCollection("mobile_sessions", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["session_id", "user_id", "device_id", "created_at"],
      properties: {
        session_id: {
          bsonType: "string",
          description: "Unique session ID"
        },
        user_id: {
          bsonType: "string",
          description: "User ID from MySQL users table"
        },
        device_id: {
          bsonType: "string",
          description: "Unique device identifier"
        },
        device_info: {
          bsonType: "object",
          properties: {
            manufacturer: { bsonType: "string" },
            model: { bsonType: "string" },
            os_version: { bsonType: "string" },
            app_version: { bsonType: "string" },
            screen_resolution: { bsonType: "string" },
            device_type: { bsonType: "string" }
          }
        },
        fcm_token: {
          bsonType: "string",
          description: "Firebase Cloud Messaging token"
        },
        last_active: {
          bsonType: "date",
          description: "Last activity timestamp"
        },
        ip_address: {
          bsonType: "string",
          description: "Last known IP address"
        },
        location_history: {
          bsonType: "array",
          items: {
            bsonType: "object"
          },
          description: "Recent location history"
        },
        app_settings: {
          bsonType: "object",
          description: "User app settings"
        },
        created_at: {
          bsonType: "date"
        },
        expires_at: {
          bsonType: "date",
          description: "Session expiration"
        }
      }
    }
  }
});

// Create indexes for mobile_sessions
db.mobile_sessions.createIndex({ session_id: 1 }, { unique: true });
db.mobile_sessions.createIndex({ user_id: 1 });
db.mobile_sessions.createIndex({ device_id: 1 });
db.mobile_sessions.createIndex({ expires_at: 1 }, { expireAfterSeconds: 0 });

// ============================================
// OFFLINE QUEUE COLLECTION
// ============================================
db.createCollection("offline_queue", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["queue_id", "user_id", "action", "data", "created_at"],
      properties: {
        queue_id: {
          bsonType: "string",
          description: "Unique queue item ID"
        },
        user_id: {
          bsonType: "string",
          description: "User ID from MySQL users table"
        },
        action: {
          bsonType: "string",
          enum: [
            "create_usulan",
            "update_usulan",
            "upload_photo",
            "update_location",
            "sync_data"
          ],
          description: "Action to perform"
        },
        data: {
          bsonType: "object",
          description: "Action data payload"
        },
        priority: {
          bsonType: "int",
          minimum: 1,
          maximum: 10,
          description: "Queue priority (1=lowest, 10=highest)"
        },
        retry_count: {
          bsonType: "int",
          description: "Number of retry attempts"
        },
        max_retries: {
          bsonType: "int",
          description: "Maximum retry attempts"
        },
        last_retry: {
          bsonType: "date",
          description: "Last retry timestamp"
        },
        status: {
          bsonType: "string",
          enum: ["pending", "processing", "completed", "failed", "cancelled"],
          description: "Queue item status"
        },
        error_message: {
          bsonType: "string",
          description: "Error message if failed"
        },
        created_at: {
          bsonType: "date"
        },
        processed_at: {
          bsonType: "date"
        }
      }
    }
  }
});

// Create indexes for offline_queue
db.offline_queue.createIndex({ queue_id: 1 }, { unique: true });
db.offline_queue.createIndex({ user_id: 1, status: 1 });
db.offline_queue.createIndex({ priority: -1, created_at: 1 });
db.offline_queue.createIndex({ status: 1 });

// ============================================
// ANALYTICS EVENTS COLLECTION
// ============================================
db.createCollection("analytics_events", {
  validator: {
    $jsonSchema: {
      bsonType: "object",
      required: ["event_name", "timestamp"],
      properties: {
        event_name: {
          bsonType: "string",
          description: "Event name"
        },
        user_id: {
          bsonType: "string",
          description: "User ID if authenticated"
        },
        session_id: {
          bsonType: "string",
          description: "Session ID"
        },
        event_data: {
          bsonType: "object",
          description: "Event specific data"
        },
        device_info: {
          bsonType: "object"
        },
        location: {
          bsonType: "object",
          properties: {
            latitude: { bsonType: "double" },
            longitude: { bsonType: "double" }
          }
        },
        timestamp: {
          bsonType: "date"
        }
      }
    }
  }
});

// Create indexes for analytics_events
db.analytics_events.createIndex({ event_name: 1, timestamp: -1 });
db.analytics_events.createIndex({ user_id: 1 });
db.analytics_events.createIndex({ timestamp: -1 });

// ============================================
// SAMPLE DATA
// ============================================

// Insert sample GPS location
db.gps_locations.insertOne({
  user_id: "1",
  latitude: -6.200000,
  longitude: 106.816666,
  altitude: 8.0,
  accuracy: 10.5,
  speed: 0.0,
  bearing: 0.0,
  timestamp: new Date(),
  activity_type: "still",
  battery_level: 85,
  device_info: {
    device_id: "sample_device_001",
    model: "Samsung Galaxy A52",
    os_version: "Android 12",
    app_version: "1.0.0"
  },
  photo_references: [],
  synced: true,
  created_at: new Date()
});

// Insert sample mobile session
db.mobile_sessions.insertOne({
  session_id: "session_" + new Date().getTime(),
  user_id: "1",
  device_id: "sample_device_001",
  device_info: {
    manufacturer: "Samsung",
    model: "Galaxy A52",
    os_version: "Android 12",
    app_version: "1.0.0",
    screen_resolution: "1080x2400",
    device_type: "smartphone"
  },
  fcm_token: "sample_fcm_token",
  last_active: new Date(),
  ip_address: "192.168.1.1",
  location_history: [],
  app_settings: {
    notifications_enabled: true,
    gps_tracking: true,
    auto_sync: true
  },
  created_at: new Date(),
  expires_at: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000) // 30 days
});

print("MongoDB schema created successfully!");
print("Collections created:");
print("- gps_locations");
print("- mobile_photos");
print("- mobile_sessions");
print("- offline_queue");
print("- analytics_events");
