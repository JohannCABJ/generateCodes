-- Sentencias DDL recomendadas para email_verifications (Oracle)
-- 1) Añadir columna updated_at
ALTER TABLE email_verifications ADD (updated_at TIMESTAMP);

-- 2) Asegurar que created_at tenga DEFAULT CURRENT_TIMESTAMP (opcional si ya existe)
ALTER TABLE email_verifications MODIFY (created_at DEFAULT CURRENT_TIMESTAMP);

-- 3) Crear índice único en email (si no existe). Oracle no tiene IF NOT EXISTS, usar PL/SQL seguro:
BEGIN
   EXECUTE IMMEDIATE 'CREATE UNIQUE INDEX ux_email_verifications_email ON email_verifications(email)';
EXCEPTION
   WHEN OTHERS THEN
     IF SQLCODE != -955 THEN -- ORA-00955: name is already used by an existing object
         RAISE;
     END IF;
END;
/

