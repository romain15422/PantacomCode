# -*- coding: utf-8 -*-
# Les modules os, glob, et sys sont utilisés pour les opérations de fichiers et les manipulations de systèmes
import os
import glob
import sys
from PIL import Image, ImageFile
# pymysql pour se connecter à une base de données MySQL
import pymysql
# slugify pour générer des noms de fichiers uniques
from slugify import slugify
# re pour les expressions régulières
import re
# unidecode pour les fonctions de normalisation de chaîne de caractères. 
import unidecode
import shutil
from pathlib import Path
# resizeimage est utilisé pour redimensionner les images.
from resizeimage import resizeimage

#import dotenv pour charger les variables d'environnement depuis le fichier .env
from dotenv import load_dotenv
env_path = Path(__file__).resolve().parent.parent / ".env"
load_dotenv(dotenv_path=env_path)

# python3.8 process_image.py
# Image.MAX_IMAGE_PIXELS = None permet de désactiver la vérification des dimensions des images par Pillow.
Image.MAX_IMAGE_PIXELS = None
# ImageFile.LOAD_TRUNCATED_IMAGES = True permet de charger des images tronquées.
ImageFile.LOAD_TRUNCATED_IMAGES = True

DB_HOST = os.getenv("DB_HOST")
DB_USER = os.getenv("DB_USER")
DB_PASSWORD = os.getenv("DB_PASSWORD")
DB_NAME = os.getenv("DB_NAME")
# connexion a la base de donnée
conn = pymysql.connect( host=DB_HOST, user=DB_USER, passwd=DB_PASSWORD, db=DB_NAME)

print("Entrez le nom du dossier d'un fournisseur (dans dossier import) ou préciser TOUS pour sélectionner l'ensemble des fournisseurs.")
# affichage de l'input pour choisir un fournisseur
fournisseur = input("Quel fournisseur ? ")

print("Choissisez un article en particulier avec sa clé x_studio_rfrence_fournisseur.")
print("Attention, vous ne pouvez pas sélectionner un article si vous sélectionné l'ensemble des fournisseur avec le paramètre TOUS, dans ce cas laissez le champ Quel article? vide.")
# affichage de l'input pour choisir un article
article = input("Quel article ? ")


#redimensionne une image en conservant les proportions et en calculant
#la hauteur en conséquence en fonction de la largeur donnée en entrée. 
#Elle prend les paramètres suivants:
#new_width: largeur à laquelle l'image doit être redimensionnée
#slug: une chaîne de caractères qui est utilisée pour générer un nom unique pour l'image
#n: un entier qui est utilisé pour générer un nom unique pour l'image
#image: l'objet image PIL à redimensionner
def process_image_ratio(new_width, slug, n, image):
    try:
        # Dimensions maximales
        max_width = 1920
        max_height = 1080
        # Calcule la hauteur de l'image en fonction de la largeur donnée en entrée pour conserver les proportions de l'image
        wpercent = (new_width / float(image.size[0]))
        new_height = int((float(image.size[1]) * float(wpercent)))
        # Plafonner les dimensions si elles dépassent les limites définies
        if new_width > max_width:
            new_width = max_width
            wpercent = (new_width / float(image.size[0]))
            new_height = int((float(image.size[1]) * float(wpercent)))
        if new_height > max_height:
            new_height = max_height
            hpercent = (new_height / float(image.size[1]))
            new_width = int((float(image.size[0]) * float(hpercent)))
        # Génère un nom de fichier unique en utilisant le paramètre slug, new_width et n
        image_name = slugify(''.join(['img_', str(new_width), 'x', str(new_height), '_', slug, '_', str(n)])) + '.webp'
        # Redimensionne l'image en utilisant la largeur donnée en entrée et la hauteur calculée
        image_redimensionnee = image.resize((new_width, new_height), Image.LANCZOS)
        # Sauvegarde l'image redimensionnée avec le nom de fichier généré dans le dossier ../uploads/images/
        image_redimensionnee.save('../uploads/images/' + image_name, 'WEBP', subsampling=0, quality=100)
        # Retourne le nom de fichier généré
        return image_name
    except Exception as e:
        print(f"Erreur1 lors de la génération de l'image {image_name}. Message d'erreur: {e}")

#redimensionne une image en créant une miniature carrée de la taille donnée en entrée. Elle prend les paramètres suivants :
#output_edge: taille de la miniature carrée à générer
#slug: une chaîne de caractères qui est utilisée pour générer un nom unique pour l'image
#n: un entier qui est utilisé pour générer un nom unique pour l'image
#image: l'objet image PIL à redimensionner
def process_image(output_edge, slug, n, image):
    try:
        # wpercent = (new_width/float(image.size[0]))
        # new_height = int((float(image.size[1])*float(wpercent)))
        image_name = slugify(''.join(['img_', str(output_edge), 'x', str(output_edge), '_', slug, '_', str(n)])) + '.webp'
        #Calcule l'échelle à utiliser pour redimensionner l'image en fonction de la taille de la miniature carrée donnée en entrée
        scale = output_edge / max(image.size)
        #Crée une nouvelle image carrée blanche de la taille donnée en entrée
        new = Image.new(image.mode, (output_edge, output_edge), (255, 255, 255))
        #Redimensionne l'image en utilisant l'échelle calculée en utilisant le filtre Image.LANCZOS
        paste = image.resize((int(image.width * scale), int(image.height * scale)), resample=Image.LANCZOS)
        #Calcule l'offset pour placer l'image redimensionnée au centre de la nouvelle image carrée
        offset = ((output_edge - paste.width) // 2, (output_edge - paste.height) // 2)

        #Colle l'image redimensionnée sur la nouvelle image carrée en utilisant l'offset calculé
        new.paste(paste, offset)
        #Sauvegarde la nouvelle image carrée avec le nom de fichier généré dans le dossier ../uploads/images/
        new.save('../uploads/images/' + image_name, subsampling=0, quality=100)
        #Retourne le nom de fichier généré
        return image_name
    except Exception as e:
        print(f"Erreur2 lors de la génération de l'image {image_name}. Message d'erreur: {e}")

#redimensionne une image en la contraint en conservant les proportions à une taille de 1200 x 630,
#Elle prend les paramètres suivants :
#slug: une chaîne de caractères qui est utilisée pour générer un nom unique pour l'image
#image: l'objet image PIL à redimensionner
def process_image_for_sharing(slug, image):
    try:
        #Redimensionne l'image pour qu'elle soit contenue dans un rectangle de 1200x630 en conservant les proportions,
        #en utilisant la fonction resize_contain de la bibliothèque Python "resizeimage".
        cover = resizeimage.resize_contain(image, [1200, 630])
        #Génère un nom de fichier unique en utilisant le paramètre slug.
        image_name = slugify(''.join(['img_', slug, '_sharing'])) + '.webp'
        #Sauvegarde la nouvelle image carrée avec le nom de fichier généré dans le dossier ../uploads/images/
        cover.save('../uploads/images/' + image_name, image.format)
        #Retourne le nom de fichier généré
        return image_name
    except Exception as e:
        print(f"Erreur3 lors de la génération de l'image {image_name}. Message d'erreur: {e}")


def copy_gif(source_path, destination_path):
    try:
        with open(source_path, 'rb') as src:
            data = src.read()
            with open(destination_path, 'wb') as dst:
                dst.write(data)
    except Exception as e:
        print(f"Erreur4 lors de la génération de l'image {source_path}. Message d'erreur: {e}")

def find_max_n(file_path, image_title):
    safe_reference = re.escape(image_title)
    
    # Cette expression régulière devrait correspondre aux fichiers qui ont le titre
    # suivi par des espaces et/ou parenthèses facultatifs, et finalement un espace ou rien avant le numéro.
    pattern = re.compile(rf"{safe_reference}(?:\s*\([^)]*\))?\s*(\d+)\.(jpg|JPG|jpeg|JPEG|png|PNG|gif|GIF|webp|WEBP|tiff|TIFF|avif|AVIF)$")
    
    max_n = 0  # On va maintenant chercher le maximum, pas seulement compter.
    
    for filepath in glob.glob(os.path.join(os.path.dirname(file_path), "*.*")):
        match = pattern.search(os.path.basename(filepath))
        if match:
            current_n = int(match.group(1))
            max_n = max(max_n, current_n)  # On met à jour max_n si nécessaire.
    
    print(f"Nombre de fichier trouvé pour {image_title}: {max_n}")
    return max_n

#traite des images de produits enregistrées sur un disque et les enregistre dans une base de données.
def process_products(cur):
    #Crée une liste vide "product_treated" qui stockera les slugs des produits traités pour éviter de les traiter à nouveau.
    product_treated = []
    #boucle qui parcourt les résultats de la requête SQL stockée dans l'objet "cur" et attribue chaque colonne à une variable appropriée.
    for id, slug, x_studio_image_title, x_studio_rfrence_pantacom, x_studio_rfrence_fournisseur, fournisseur, x_studio_couleurs in cur.fetchall():
        if isinstance(fournisseur, int):
            # Requête SQL pour récupérer le nom du fournisseur à partir de l'ID du fournisseur
            cur.execute("SELECT name FROM fournisseur WHERE fournisseur_id = %s", (fournisseur,))
            fournisseur = cur.fetchone()[0]
        #Si le slug du produit a déjà été traité, la boucle continue.
        if slug in product_treated:
            continue
        #Si le produit n'a pas été traité auparavant, son slug est ajouté à la liste "product_treated".
        product_treated.append(slug)

        # if x_studio_rfrence_pantacom != 'RD.60234':
        #     continue
        #Crée un chemin absolu vers l'image du produit en combinant des chaînes de caractères contenant le nom du fournisseur,
        #le dossier d'images et le nom de l'image.
        file_path = os.path.abspath('../import/' + str(fournisseur) + '/images/' + str(x_studio_image_title))
        n_max = find_max_n(file_path, x_studio_image_title)
        if n_max == 0:
            print(f"Aucune image '{image_title}' n'a été trouvée pour le produit '{x_studio_rfrence_fournisseur}'.")
        # Loop from 1 to n_max to process all related images
        for n in range(1, n_max + 1):
            image_processed = False  # Flag to check if the image is processed successfully
            for extension in ('jpg', 'jpeg', 'png', 'gif', 'tiff', 'webp', 'avif', 'PNG', 'JPG', 'JPEG', 'GIF', 'TIFF', 'WEBP', 'AVIF'):
                #crée le chemin d'accès complet à l'image en combinant le chemin d'accès du fichier avec le numéro de séquence "n" et l'extension du fichier.
                image_path = file_path + ' ' + str(n) + '.' + extension
                # Cette ligne initialise une variable new_slug à une chaîne de caractères vide.
                new_slug = ''
                #Si la variable "x_studio_couleurs" est définie, cela signifie que le produit a des options de couleurs.
                if x_studio_couleurs:
                    #la chaîne de caractères "x_studio_couleurs" est divisée en une liste de chaînes de caractères séparées par des points-virgules.
                    colors = x_studio_couleurs.split(';')
                    #parcourt la liste de couleurs.
                    for color in colors:
                        #Les caractères spéciaux dans le nom de couleur sont remplacés par des tirets.
                        color_clean = unidecode.unidecode(color.replace('/', '-').replace('\'', '-'))
                        #Un nouveau chemin d'accès complet est créé avec la couleur ajoutée au nom de fichier.
                        image_path_test = file_path + '(' + color_clean + ')' + ' ' + str(n) + '.' + extension
                        # print(image_path_test)
                        #vérifie si le chemin d'accès complet existe.
                        if os.path.exists(image_path_test):
                            #met à jour le chemin d'accès complet de l'image s'il existe.
                            image_path = image_path_test
                            #crée une nouvelle chaîne de caractères new_slug avec la couleur ajoutée au nom de fichier.
                            new_slug = slug + '-c-' + color + '-c-'

                #affecte la valeur de new_slug à la valeur de slug si new_slug est une chaîne de caractères vide.
                new_slug = new_slug or slug
                # print(new_slug)


                # pattern = '\(([a-z-]*)\)'
                # print(file_path)
                # match = re.search(pattern, file_path)
                # file_path = re.sub(pattern, '', file_path)
                #
                # print(match)
                # print(file_path)

                #vérifie si le chemin d'accès complet de l'image existe.
                try:
                    if os.path.exists(image_path):
                        image_processed = True
                        if extension == 'gif':
                            # Pour les fichiers GIF, copiez simplement le fichier vers le nouveau répertoire
                            import shutil
                            new_image_name = slugify(''.join(['img_', slug, '_', str(n)])) + '.gif'
                            new_image_path = '../uploads/images/' + new_image_name
                            shutil.copy2(image_path, new_image_path)
                            is_main = 1000
                            # Insertion dans la base de données
                            cur.execute("INSERT INTO `images` (`product_id`, `image_default`, `is_main`, `storage`, `x_studio_rfrence_pantacom`) VALUES (%s, %s, %s, 'local', %s)",
                                        (id, new_image_name, is_main, x_studio_rfrence_pantacom))
                            conn.commit()
                            print("Image: "+new_image_path+" processed successfully!")
                        else:
                            if not image_path.endswith('.gif'):
                                # print('found : ' + image_path)
                                #ouvre le fichier d'image situé à image_path et stocke l'image dans la variable image
                                image = Image.open(image_path)
                                #convertit l'image ouverte en mode RGBA, qui est un format d'image avec un canal alpha (transparence) ajouté au format RVB (rouge, vert, bleu).
                                image = image.convert('RGBA')
                                #appel la fonction process_image_ratio et renvoie une version redimensionnée de l'image spécifiée stockée dans la variable img_small.
                                img_small = process_image_ratio(300, new_slug, n, image)
                                #appel à nouveau la fonction process_image_ratio() avec différents arguments pour renvoyer une version plus grande de l'image spécifiée et stockée dans la variable img_big.
                                img_big = process_image_ratio(1920, new_slug, n, image)
                                #appel la  fonction process_image() et renvoie une autre version redimensionnée de l'image spécifiée et la stocke dans la variable img_default.
                                img_default = process_image(500, new_slug, n, image)
                                #appel la fonction process_image_for_sharing(), si la variable n est égale à 1, sinon la variable img_sharing est initialisée à une chaîne vide ('').
                                img_sharing = process_image_for_sharing(new_slug, image) if n == 1 else ''
                                #initialise la variable is_main à la valeur de la variable n.
                                is_main = n #1 if n == 1 else 0
                                #une requête SQL INSERT qui est exécutée en utilisant un curseur (cur). La requête insère des données dans la table images de la base de données. Les colonnes de la table sont spécifiées entre les apostrophes et séparées par des virgules. Les valeurs à insérer sont spécifiées en utilisant la méthode %s qui indique qu'elles seront fournies sous forme de paramètres, passés sous forme de tuple en second argument de execute().
                                res = cur.execute("INSERT INTO `images` (`product_id`, `image_default`, `image_big`, `image_small`, `image_sharing`, `is_main`, `storage`, `x_studio_rfrence_pantacom`) VALUES (%s, %s, %s, %s, %s, %s, 'local', %s)",
                                (id, img_default, img_big, img_small, img_sharing, is_main, x_studio_rfrence_pantacom))
                                #enregistre les modifications apportées à la base de données.
                                conn.commit()
                                #affiche le chemin de l'image
                                print("Image: "+image_path+" processed successfully!")
                except Exception as e:
                    print(f"Erreur5 lors de la copie du GIF {image_path}. Message d'erreur: {e}")
                    continue       
            if not image_processed:
                print(f"Failed to process image number {n} for slug {slug}. Moving to the next image...")
#vérifie si le fournisseur est égal à 'TOUS'. Si oui, cela signifie que toutes les images doivent être traitées, sinon seule une entreprise spécifique doit être traitée.
if fournisseur == 'TOUS' and article == "":

    # abspath = os.path.abspath('../import/')

    ### Remove old images
    cur = conn.cursor()
    cur.execute( "TRUNCATE TABLE images")

    # Remove old images files
    files = glob.glob('../uploads/images/*')
    for f in files:
        os.remove(f)

    ### Add new images
    cur = conn.cursor()
    cur.execute("SELECT id, slug, x_studio_image_title, x_studio_rfrence_pantacom, x_studio_rfrence_fournisseur, fournisseur_id, x_studio_couleurs FROM products")

    process_products(cur)

elif fournisseur!= 'TOUS' and article != '' :
    #utilise la bibliothèque os pour obtenir le chemin absolu du dossier ../import/ et ajouter le nom du fournisseur pour obtenir le dossier spécifique à ce fournisseur.
    abspath = os.path.abspath('../import/' + fournisseur + '/')

    #vérifie si le chemin abspath existe. Si le dossier du fournisseur n'existe pas, la sortie est interrompue.
    if not os.path.exists(abspath):
        print("Fournisseur not found")
        exit()

    ### Remove old images
    cur = conn.cursor()
    cur.execute( " SELECT x_studio_rfrence_pantacom FROM products INNER JOIN fournisseur ON products.fournisseur_id = fournisseur.fournisseur_id WHERE fournisseur.name = %s AND x_studio_rfrence_fournisseur = %s", (fournisseur, article))

    #commence une boucle pour chaque ligne sélectionnée à l'étape précédente. fetchall() récupère toutes les lignes sélectionnées par la requête SQL.
    for x_studio_rfrence_pantacom in cur.fetchall():

        cur.execute( "SELECT image_default, image_big, image_small, image_sharing FROM images WHERE x_studio_rfrence_pantacom = %s", x_studio_rfrence_pantacom)
        for image_default, image_big, image_small, image_sharing in cur.fetchall():
            try:
                os.remove('../uploads/images/' + image_default)
                os.remove('../uploads/images/' + image_big)
                os.remove('../uploads/images/' + image_small)
                os.remove('../uploads/images/' + image_sharing)
            except:
                pass

        # Remove images from database
        cur.execute("DELETE FROM images WHERE x_studio_rfrence_pantacom = %s", x_studio_rfrence_pantacom)
        conn.commit()

        print('images removed : ' + x_studio_rfrence_pantacom[0])


    ### Add new images
    cur = conn.cursor()
    cur.execute( "SELECT products.id, products.slug, products.x_studio_image_title, products.x_studio_rfrence_pantacom, products.x_studio_rfrence_fournisseur,fournisseur.name, products.x_studio_couleurs FROM products INNER JOIN fournisseur ON products.fournisseur_id = fournisseur.fournisseur_id WHERE fournisseur.name = %s AND products.x_studio_rfrence_fournisseur = %s", (fournisseur, article))

    process_products(cur)

else:
    #utilise la bibliothèque os pour obtenir le chemin absolu du dossier ../import/ et ajouter le nom du fournisseur pour obtenir le dossier spécifique à ce fournisseur.
    abspath = os.path.abspath('../import/' + fournisseur + '/')

    #vérifie si le chemin abspath existe. Si le dossier du fournisseur n'existe pas, la sortie est interrompue.
    if not os.path.exists(abspath):
        print("Fournisseur not found")
        exit()

    ### Remove old images
    cur = conn.cursor()
    cur.execute( "SELECT products.x_studio_rfrence_pantacom FROM products INNER JOIN fournisseur ON products.fournisseur_id = fournisseur.fournisseur_id WHERE fournisseur.name = %s", (fournisseur,))

    #commence une boucle pour chaque ligne sélectionnée à l'étape précédente. fetchall() récupère toutes les lignes sélectionnées par la requête SQL.
    for x_studio_rfrence_pantacom in cur.fetchall():

        cur.execute( "SELECT image_default, image_big, image_small, image_sharing FROM images WHERE x_studio_rfrence_pantacom = %s", x_studio_rfrence_pantacom)
        for image_default, image_big, image_small, image_sharing in cur.fetchall():
            try:
                os.remove('../uploads/images/' + image_default)
                os.remove('../uploads/images/' + image_big)
                os.remove('../uploads/images/' + image_small)
                os.remove('../uploads/images/' + image_sharing)
            except:
                pass

        # Remove images from database
        cur.execute("DELETE FROM images WHERE x_studio_rfrence_pantacom = %s", x_studio_rfrence_pantacom)
        conn.commit()

        print('images removed : ' + x_studio_rfrence_pantacom[0])


    ### Add new images
    cur = conn.cursor()
    cur.execute( "SELECT products.id, products.slug, products.x_studio_image_title, products.x_studio_rfrence_pantacom, products.x_studio_rfrence_fournisseur,fournisseur.name, products.x_studio_couleurs FROM products INNER JOIN fournisseur ON products.fournisseur_id = fournisseur.fournisseur_id WHERE fournisseur.name = %s", (fournisseur,))

    process_products(cur)


conn.close()
