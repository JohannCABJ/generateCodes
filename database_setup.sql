
-- Secuencia para la tabla email_verifications
CREATE SEQUENCE email_verifications_seq
START WITH 1
INCREMENT BY 1
NOCACHE
NOCYCLE;

-- Tabla para almacenar códigos de verificación temporales
CREATE TABLE email_verifications (
    id NUMBER PRIMARY KEY,
    email VARCHAR2(255) NOT NULL,
    code VARCHAR2(6) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_email_verifications_email UNIQUE (email)
);

-- Índices para mejorar rendimiento
CREATE INDEX idx_email_verifications_email_code ON email_verifications (email, code);
CREATE INDEX idx_email_verifications_expires ON email_verifications (expires_at);

-- Trigger para auto-incrementar el ID
CREATE OR REPLACE TRIGGER trg_email_verifications_id
    BEFORE INSERT ON email_verifications
    FOR EACH ROW
BEGIN
    IF :NEW.id IS NULL THEN
        :NEW.id := email_verifications_seq.NEXTVAL;
    END IF;
END;

/

-- Trigger para actualizar updated_at automáticamente en email_verifications
CREATE OR REPLACE TRIGGER trg_email_verifications_updated_at
    BEFORE UPDATE ON email_verifications
    FOR EACH ROW
BEGIN
    :NEW.updated_at := CURRENT_TIMESTAMP;
END;
/

-- Si ya tienes una tabla de usuarios (en una reunion creo que me habias dicho que ya tenias una para el manejo de los tokens), agregar esta columna

-- ALTER TABLE users ADD email_verified NUMBER(1) DEFAULT 0;

-- Opcional: Crear tabla de usuarios si no existe (adapta según necesidades)
-- Secuencia para usuarios
CREATE SEQUENCE users_seq
START WITH 1
INCREMENT BY 1
NOCACHE
NOCYCLE;

-- Tabla de usuarios básica
CREATE TABLE users (
    id NUMBER PRIMARY KEY,
    name VARCHAR2(255) NOT NULL,
    email VARCHAR2(255) UNIQUE NOT NULL,
    password VARCHAR2(255) NOT NULL,
    email_verified NUMBER(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Trigger para auto-incrementar el ID de usuarios
CREATE OR REPLACE TRIGGER trg_users_id
    BEFORE INSERT ON users
    FOR EACH ROW
BEGIN
    IF :NEW.id IS NULL THEN
        :NEW.id := users_seq.NEXTVAL;
    END IF;
END;
/
-- Trigger para actualizar updated_at automáticamente
CREATE OR REPLACE TRIGGER trg_users_updated_at
    BEFORE UPDATE ON users
    FOR EACH ROW
BEGIN
    :NEW.updated_at := CURRENT_TIMESTAMP;
END;
