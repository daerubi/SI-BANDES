# ============================================================
# SI-BANDES — Dockerfile (Node.js Fullstack)
# Sistem Informasi Bantuan Sosial Desa
# ============================================================
FROM node:18-alpine

# Install system dependencies (for sqlite3, gcc, make etc.)
RUN apk add --no-cache \
    git \
    curl \
    python3 \
    make \
    g++ \
    && addgroup -S nodegroup \
    && adduser -S nodeuser -G nodegroup

# Set working directory
WORKDIR /var/www/html

# Copy package files first for caching
COPY package.json package-lock.json ./

# Install production dependencies
RUN npm install --production --silent

# Copy project files
COPY . .

# Initialize database from schema if it does not exist
RUN chmod +x init-db.js && node init-db.js

# Expose port 80 (will be used by nginx reverse proxy or direct Node.js)
EXPOSE 80

# Start Node.js server
CMD ["node", "server.js"]
