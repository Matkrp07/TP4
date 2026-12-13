# Helpdesk –TP4

3.1.4 
- users : la clé primaire est id.
- tickets : la clé primaire est id.
----------------------------
FOREIGN KEY (user_id)
REFERENCES users(id)
Cela signifie qu'un ticket est associé à un utilisateur existant.
----------------------------
email VARCHAR(190) NOT NULL UNIQUE
La contrainte UNIQUE empêche deux utilisateurs d'avoir la même adresse e-mail.
----------------------------
La colonne user_id est NOT NULL et possède une clé étrangère vers users(id).
----------------------------
