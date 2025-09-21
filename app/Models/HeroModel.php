<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroModel extends Model
{
    protected $table = 'superhero';
    protected $primaryKey = 'id';
    protected $allowedFields = ['superhero_name', 'full_name', 'gender_id', 'eye_colour_id', 'hair_colour_id', 'skin_colour_id', 'race_id', 'publisher_id', 'alignment_id', 'height_cm', 'weight_kg'];

    // Busca heroes por nombre
    public function searchHeroes($searchTerm)
    {
        $builder = $this->db->table('superhero.superhero s');
        $builder->select('s.id, s.superhero_name, s.full_name');
        $builder->like('s.superhero_name', $searchTerm);
        $builder->orLike('s.full_name', $searchTerm);
        $builder->limit(10);
        
        return $builder->get()->getResultArray();
    }

    // Obtiene un heroe por ID
    public function getHeroById($heroId)
    {
        $builder = $this->db->table('superhero.superhero s');
        $builder->select('s.id, s.superhero_name, s.full_name, s.height_cm, s.weight_kg, 
                         g.gender, a.alignment, p.publisher_name, r.race');
        $builder->join('superhero.gender g', 's.gender_id = g.id', 'left');
        $builder->join('superhero.alignment a', 's.alignment_id = a.id', 'left');
        $builder->join('superhero.publisher p', 's.publisher_id = p.id', 'left');
        $builder->join('superhero.race r', 's.race_id = r.id', 'left');
        $builder->where('s.id', $heroId);
        
        return $builder->get()->getRowArray();
    }

    // Obtiene atributos de un heroe
    public function getHeroAttributes($heroId)
    {
        $builder = $this->db->table('superhero.hero_attribute ha');
        $builder->select('a.attribute_name, ha.attribute_value');
        $builder->join('superhero.attribute a', 'ha.attribute_id = a.id');
        $builder->where('ha.hero_id', $heroId);
        $builder->orderBy('a.attribute_name');
        
        return $builder->get()->getResultArray();
    }

    // Obtiene poderes de un heroe
    public function getHeroPowers($heroId)
    {
        $builder = $this->db->table('superhero.hero_power hp');
        $builder->select('sp.power_name');
        $builder->join('superhero.superpower sp', 'hp.power_id = sp.id');
        $builder->where('hp.hero_id', $heroId);
        $builder->orderBy('sp.power_name');
        
        return $builder->get()->getResultArray();
    }

    // Obtiene info completa de un heroe
    public function getCompleteHeroInfo($heroId)
    {
        $hero = $this->getHeroById($heroId);
        
        if (!$hero) {
            return null;
        }

        $hero['attributes'] = $this->getHeroAttributes($heroId);
        $hero['powers'] = $this->getHeroPowers($heroId);
        
        return $hero;
    }

    // Busca heroes con toda su info
    public function searchHeroesComplete($searchTerm)
    {
        $heroes = $this->searchHeroes($searchTerm);
        $completeHeroes = [];

        foreach ($heroes as $hero) {
            $completeInfo = $this->getCompleteHeroInfo($hero['id']);
            if ($completeInfo) {
                $completeHeroes[] = $completeInfo;
            }
        }

        return $completeHeroes;
    }
}